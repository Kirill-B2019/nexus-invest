<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Управление пользователями, ролями и разрешениями.
 */
class RolesAdminController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('lk.admin.roles.users');
    }

    // --- Пользователи ---

    public function users(): View
    {
        $users = User::query()
            ->with('roles')
            ->orderBy('name')
            ->paginate(50, ['id', 'name', 'email', 'created_at']);
        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();

        return view('app.pages.roles-admin.users', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function userEdit(User $user): View
    {
        $isSuperAdmin = request()->user()->hasRole('super-admin');
        abort_if(! $isSuperAdmin && $user->hasAnyRole(['super-admin', 'admin', 'roles-admin', 'messenger-admin']), 403);

        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();
        if (! $isSuperAdmin) {
            $roles = $roles->whereIn('name', $this->assignableRoles())->values();
        }
        $permissions = $isSuperAdmin
            ? Permission::where('guard_name', 'web')->orderBy('name')->get()
            : collect();

        return view('app.pages.roles-admin.user-edit', [
            'user' => $user,
            'roles' => $roles,
            'permissions' => $permissions,
        ]);
    }

    public function userUpdate(Request $request, User $user): RedirectResponse
    {
        $isSuperAdmin = $request->user()->hasRole('super-admin');
        abort_if(! $isSuperAdmin && $user->hasAnyRole(['super-admin', 'admin', 'roles-admin', 'messenger-admin']), 403);

        $request->validate([
            'roles' => 'sometimes|array',
            'roles.*' => 'string|exists:roles,name',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $roleNames = $request->input('roles', []);
        if (! $isSuperAdmin) {
            abort_if(
                collect($roleNames)->diff($this->assignableRoles())->isNotEmpty()
                    || $request->filled('permissions'),
                403,
                __('Администратор ролей может назначать только стандартные роли кабинета.')
            );
        }

        $user->syncRoles($roleNames);

        if ($isSuperAdmin) {
            $permissionIds = array_filter(array_map('intval', (array) $request->input('permissions', [])));
            $permissions = $permissionIds ? Permission::whereIn('id', $permissionIds)->get() : collect();
            $user->syncPermissions($permissions);
        }

        return redirect()
            ->route('lk.admin.roles.users')
            ->with('status', __('Роли и разрешения пользователя :name обновлены.', ['name' => $user->name]));
    }

    /**
     * Roles that do not grant administrative or integration-management powers.
     *
     * @return list<string>
     */
    private function assignableRoles(): array
    {
        return ['cabinet-user', 'investor', 'initiator', 'expert', 'esg', 'analyst', 'buyer'];
    }

    // --- Роли ---

    public function roles(): View
    {
        $roles = Role::where('guard_name', 'web')
            ->withCount('permissions')
            ->orderBy('name')
            ->get();

        return view('app.pages.roles-admin.roles', ['roles' => $roles]);
    }

    public function roleCreate(): View
    {
        $permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();

        return view('app.pages.roles-admin.role-form', [
            'role' => null,
            'permissions' => $permissions,
        ]);
    }

    public function roleStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'slug' => 'nullable|string|max:500',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $request->input('name'),
            'guard_name' => 'web',
            'slug' => $request->input('slug'),
        ]);
        $permissionIds = array_filter(array_map('intval', (array) $request->input('permissions', [])));
        $role->syncPermissions(
            $permissionIds ? Permission::whereIn('id', $permissionIds)->get() : []
        );

        return redirect()
            ->route('lk.admin.roles.roles')
            ->with('status', __('Роль :name создана.', ['name' => $role->name]));
    }

    public function roleEdit(Role $role): View
    {
        abort_if($this->isSystemRole($role), 403, __('Системные роли защищены от изменения.'));
        $permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();
        $role->load('permissions');

        return view('app.pages.roles-admin.role-form', [
            'role' => $role,
            'permissions' => $permissions,
        ]);
    }

    public function roleUpdate(Request $request, Role $role): RedirectResponse
    {
        abort_if($this->isSystemRole($role), 403, __('Системные роли защищены от изменения.'));

        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)->where('guard_name', 'web')],
            'slug' => 'nullable|string|max:500',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $role->update([
            'name' => $request->input('name'),
            'slug' => $request->input('slug'),
        ]);
        $permissionIds = array_filter(array_map('intval', (array) $request->input('permissions', [])));
        $role->syncPermissions(
            $permissionIds ? Permission::whereIn('id', $permissionIds)->get() : []
        );

        return redirect()
            ->route('lk.admin.roles.roles')
            ->with('status', __('Роль :name обновлена.', ['name' => $role->name]));
    }

    public function roleDestroy(Role $role): RedirectResponse
    {
        abort_if($this->isSystemRole($role), 403, __('Системные роли защищены от удаления.'));
        $name = $role->name;
        $role->delete();

        return redirect()
            ->route('lk.admin.roles.roles')
            ->with('status', __('Роль :name удалена.', ['name' => $name]));
    }

    // --- Разрешения ---

    public function permissions(): View
    {
        $permissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('app.pages.roles-admin.permissions', ['permissions' => $permissions]);
    }

    public function permissionCreate(): View
    {
        return view('app.pages.roles-admin.permission-form', ['permission' => null]);
    }

    public function permissionStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'slug' => 'nullable|string|max:500',
        ]);

        Permission::create([
            'name' => $request->input('name'),
            'guard_name' => 'web',
            'slug' => $request->input('slug'),
        ]);

        return redirect()
            ->route('lk.admin.roles.permissions')
            ->with('status', __('Разрешение :name создано.', ['name' => $request->input('name')]));
    }

    public function permissionEdit(Permission $permission): View
    {
        return view('app.pages.roles-admin.permission-form', ['permission' => $permission]);
    }

    public function permissionUpdate(Request $request, Permission $permission): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,'.$permission->id,
            'slug' => 'nullable|string|max:500',
        ]);

        $permission->update([
            'name' => $request->input('name'),
            'slug' => $request->input('slug'),
        ]);

        return redirect()
            ->route('lk.admin.roles.permissions')
            ->with('status', __('Разрешение :name обновлено.', ['name' => $permission->name]));
    }

    public function permissionDestroy(Permission $permission): RedirectResponse
    {
        $name = $permission->name;
        $permission->delete();

        return redirect()
            ->route('lk.admin.roles.permissions')
            ->with('status', __('Разрешение :name удалено.', ['name' => $name]));
    }

    private function isSystemRole(Role $role): bool
    {
        return array_key_exists($role->name, config('lk.roles', []))
            || in_array($role->name, ['super-admin', 'roles-admin', 'messenger-admin'], true);
    }
}
