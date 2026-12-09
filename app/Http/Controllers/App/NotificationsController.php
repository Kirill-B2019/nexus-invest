<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Уведомления ЛК: страница списка, API для колокольчика, отметка прочитанным.
 */
class NotificationsController extends Controller
{
    /** Количество уведомлений в выпадающем списке колокольчика */
    private const DROPDOWN_LIMIT = 10;

    /** Порядок важности для сортировки (сначала более важные). */
    private const IMPORTANCE_ORDER = ['urgent', 'high', 'normal', 'low'];

    private function orderByImportance(Builder|Relation $query): Builder|Relation
    {
        if ($query->getConnection()->getDriverName() === 'sqlite') {
            return $query->orderByRaw(
                "CASE json_extract(data, '$.importance') WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 WHEN 'low' THEN 3 ELSE 4 END"
            );
        }

        $order = implode("','", self::IMPORTANCE_ORDER);

        return $query->orderByRaw("FIELD(JSON_UNQUOTE(JSON_EXTRACT(data, '$.importance')), '{$order}') ASC");
    }

    /**
     * Запрос активных (не истёкших) уведомлений с сортировкой.
     */
    private function activeQuery(Builder|Relation $query, bool $onlyUnread = false): Builder|Relation
    {
        $now = now()->toIso8601String();
        $query->where(function ($q) use ($now) {
            $q->whereNull('data->expires_at')
                ->orWhere('data->expires_at', '>', $now);
        });
        if ($onlyUnread) {
            $query->whereNull('read_at');
        }
        $this->orderByImportance($query)->orderByDesc('created_at');

        return $query;
    }

    /**
     * Страница «Уведомления» (/lk/notifications).
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $validated = $request->validate([
            'filter' => ['nullable', 'string', 'in:active,unread,expired'],
            'category' => ['nullable', 'string', 'in:all,finance,projects,security'],
        ]);
        $filter = $validated['filter'] ?? 'active';
        $category = $validated['category'] ?? 'all';
        $query = $user->notifications();

        if ($filter === 'expired') {
            $query->whereNotNull('data->expires_at')
                ->where('data->expires_at', '<=', now()->toIso8601String());
        } else {
            $now = now()->toIso8601String();
            $query->where(function ($q) use ($now) {
                $q->whereNull('data->expires_at')->orWhere('data->expires_at', '>', $now);
            });
            if ($filter === 'unread') {
                $query->whereNull('read_at');
            }
        }
        if ($category !== 'all') {
            $this->filterByCategory($query, $category);
        }
        $this->orderByImportance($query)->orderByDesc('created_at');

        $notifications = $query->paginate(20)->withQueryString();

        return view('app.pages.notifications.index', [
            'notifications' => $notifications,
            'filter' => $filter,
            'category' => $category,
        ]);
    }

    /**
     * Categorize existing notifications from their optional category metadata or searchable content.
     */
    private function filterByCategory(Builder|Relation $query, string $category): void
    {
        $terms = match ($category) {
            'finance' => ['платеж', 'платёж', 'выплат', 'дивиденд', 'кошел', 'инвестиц', 'транш'],
            'projects' => ['проект', 'модерац', 'отчет', 'отчёт'],
            'security' => ['безопас', 'парол', 'вход', 'верификац', 'kyc', 'доступ'],
        };
        $driver = $query->getConnection()->getDriverName();
        $content = $driver === 'sqlite'
            ? "LOWER(COALESCE(json_extract(data, '$.title'), '') || ' ' || COALESCE(json_extract(data, '$.body'), '') || ' ' || COALESCE(json_extract(data, '$.link'), ''))"
            : "LOWER(CONCAT(COALESCE(JSON_UNQUOTE(JSON_EXTRACT(data, '$.title')), ''), ' ', COALESCE(JSON_UNQUOTE(JSON_EXTRACT(data, '$.body')), ''), ' ', COALESCE(JSON_UNQUOTE(JSON_EXTRACT(data, '$.link')), '')))";

        $query->where(function ($categoryQuery) use ($category, $terms, $content) {
            $categoryQuery->where('data->category', $category)
                ->orWhere(function ($inferredQuery) use ($terms, $content) {
                    $inferredQuery->whereNull('data->category')
                        ->where(function ($textQuery) use ($terms, $content) {
                            foreach ($terms as $term) {
                                $textQuery->orWhereRaw("{$content} LIKE ?", ['%'.$term.'%']);
                            }
                        });
                });
        });
    }

    /**
     * API для колокольчика: счётчик непрочитанных; список — последние N активных уведомлений (от новых к старым).
     */
    public function dropdown(Request $request): JsonResponse
    {
        $user = $request->user();
        $unreadQuery = $user->notifications();
        $this->activeQuery($unreadQuery, true);
        $count = $unreadQuery->count();

        $listQuery = $user->notifications();
        $this->activeQuery($listQuery, false);
        $items = $listQuery->limit(self::DROPDOWN_LIMIT)->get();

        $list = $items->map(function ($n) {
            $data = $n->data;

            return [
                'id' => $n->id,
                'title' => $data['title'] ?? '',
                'body' => \Illuminate\Support\Str::limit($data['body'] ?? '', 80),
                'link' => $data['link'] ?? null,
                'importance' => $data['importance'] ?? 'normal',
                'created_at' => $n->created_at->format('d.m.Y H:i'),
                'unread' => $n->read_at === null,
            ];
        });

        return response()->json([
            'count' => $count,
            'items' => $list,
        ]);
    }

    /**
     * Отметить уведомление прочитанным и опционально редирект по ссылке.
     * При AJAX (колокольчик): возвращает link для перехода по клику.
     * При форме (страница уведомлений): всегда остаёмся на странице уведомлений.
     */
    public function markRead(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
            $link = $notification->data['link'] ?? null;
            if ($request->wantsJson()) {
                return response()->json(['read' => true, 'link' => $link]);
            }

            // Форма «Прочитано» на странице уведомлений — всегда остаёмся на странице
            return redirect()->route('lk.notifications.index')->with('status', __('Уведомление отмечено прочитанным.'));
        }

        if ($request->wantsJson()) {
            return response()->json(['read' => false], 404);
        }

        return redirect()->route('lk.notifications.index');
    }

    /**
     * Отметить все активные уведомления прочитанными.
     */
    public function markAllRead(Request $request): RedirectResponse
    {
        $now = now()->toIso8601String();
        $request->user()->notifications()
            ->whereNull('read_at')
            ->where(function ($q) use ($now) {
                $q->whereNull('data->expires_at')->orWhere('data->expires_at', '>', $now);
            })
            ->update(['read_at' => now()]);

        return redirect()->route('lk.notifications.index')->with('status', __('Все уведомления отмечены прочитанными.'));
    }
}
