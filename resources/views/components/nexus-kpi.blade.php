{{--
|НЕКСУС ЛК 2026-12-07 Список KPI «ключ-значение».
| $rows: [['k' => 'Собрано', 'v' => '68,2 млн ₽'], …]
| Пример: <x-nexus-kpi :rows="$kpi" />
--}}
@props(['rows' => []])
<div>
    @foreach ($rows as $row)
        <div class="nk-kpi">
            <span class="k">{{ $row['k'] }}</span>
            <span class="v">{{ $row['v'] }}</span>
        </div>
    @endforeach
</div>
