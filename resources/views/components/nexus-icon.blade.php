{{--
|НЕКСУС ЛК 2026-12-07 Инлайн-SVG иконки (штриховые, 24×24, stroke: currentColor).
| Использование: <x-nexus-icon name="wallet" :size="20" />
| Неизвестное имя выводит пустой svg — ошибок падения нет.
--}}
@php
    $nkIcons = [
        'grid'    => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.6"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.6"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.6"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.6"/>',
        'layers'  => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12.5 9 5 9-5"/><path d="m3 17 9 5 9-5"/>',
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/>',
        'target'  => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2" fill="currentColor" stroke="none"/>',
        'wallet'  => '<path d="M3 7.5A2.5 2.5 0 0 1 5.5 5h13A2.5 2.5 0 0 1 21 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 16.5v-9Z"/><path d="M3 9.5h18"/><path d="M16.5 13.5h.01"/>',
        'doc'     => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5"/><path d="M9 13h6M9 17h4"/>',
        'chat'    => '<path d="M21 12a8 8 0 0 1-8 8H4l2.3-2.9A8 8 0 1 1 21 12Z"/><path d="M9 11h6M9 14.5h3"/>',
        'bell'    => '<path d="M18 9a6 6 0 1 0-12 0c0 6-2.5 7-2.5 7h17S18 15 18 9Z"/><path d="M10.3 20a2 2 0 0 0 3.4 0"/>',
        'shield'  => '<path d="M12 3l7.5 3v5.5c0 4.6-3.2 8.4-7.5 9.5-4.3-1.1-7.5-4.9-7.5-9.5V6L12 3Z"/><path d="m9 12 2.2 2.2L15.5 10"/>',
        'plus'    => '<path d="M12 5v14M5 12h14"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/>',
        'book'    => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5v-13Z"/><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20"/>',
        'leaf'    => '<path d="M20 4c-9 0-14 4.5-14 11a7 7 0 0 0 1 3.8C8.5 13 12 10 17 9c-4 2-7 5.5-8 10"/><path d="M20 4c0 9-4.5 15-11 16"/>',
        'chart'   => '<path d="M3 21h18"/><path d="M6 17v-5"/><path d="M11 17V8"/><path d="M16 17v-8"/><path d="M21 17V4"/>',
        'cart'    => '<circle cx="9" cy="20" r="1.4"/><circle cx="17.5" cy="20" r="1.4"/><path d="M3 4h2l2.4 11h11.2L21 7H6"/>',
        'check'   => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.4 2.4L15.5 9.8"/>',
        'coin'    => '<circle cx="12" cy="12" r="9"/><path d="M12 6.5v11M9.2 8.8c0-1 1.2-1.6 2.8-1.6s2.8.6 2.8 1.6c0 2.8-5.6 1.6-5.6 4.4 0 1 1.2 1.6 2.8 1.6s2.8-.6 2.8-1.6"/>',
        'users'   => '<circle cx="9" cy="8" r="3.5"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/><path d="M16 5a3.2 3.2 0 0 1 0 6"/><path d="M17.5 14.5a5.4 5.4 0 0 1 3 5.5"/>',
        'settings'=> '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1 1.55V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1-1.55 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.7 1.7 0 0 0 .34-1.87 1.7 1.7 0 0 0-1.55-1H3a2 2 0 1 1 0-4h.09a1.7 1.7 0 0 0 1.55-1 1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.7 1.7 0 0 0 1.87.34h.09a1.7 1.7 0 0 0 1-1.55V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1 1.55 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.7 1.7 0 0 0-.34 1.87v.09a1.7 1.7 0 0 0 1.55 1H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.55 1Z"/>',
        'menu'    => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'sidebar' => '<rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M9.5 4v16"/>',
        'x'       => '<path d="m6 6 12 12M18 6 6 18"/>',
        'logout'  => '<path d="M9 21H5.5A1.5 1.5 0 0 1 4 19.5v-15A1.5 1.5 0 0 1 5.5 3H9"/><path d="m15 16 4-4-4-4"/><path d="M19 12H9"/>',
        'info'    => '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01M12 11.5V16"/>',
        'alert'   => '<path d="M12 3 1.8 20.2h20.4L12 3Z"/><path d="M12 9.5v4.5M12 17h.01"/>',
        'download'=> '<path d="M12 3v12"/><path d="m7.5 10.5 4.5 4.5 4.5-4.5"/><path d="M4 20h16"/>',
        'upload'  => '<path d="M12 15V3"/><path d="m7.5 7.5 4.5-4.5 4.5 4.5"/><path d="M4 20h16"/>',
        'edit'    => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/>',
        'trash'   => '<path d="M4 7h16"/><path d="M9 7V5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 5v2"/><path d="M6.5 7 8 20a1.5 1.5 0 0 0 1.5 1.5h5A1.5 1.5 0 0 0 16 20l1.5-13"/>',
        'eye'     => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'send'    => '<path d="m22 2-11 11"/><path d="m22 2-7 20-4-9-9-4 20-7Z"/>',
        'chevron' => '<path d="m9 6 6 6-6 6"/>',
        'up'      => '<path d="M12 19V5"/><path d="m6 11 6-6 6 6"/>',
        'down'    => '<path d="M12 5v14"/><path d="m6 13 6 6 6-6"/>',
        'filter'  => '<path d="M4 5h16"/><path d="M7 12h10"/><path d="M10 19h4"/>',
        'calendar'=> '<rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M3 10h18"/><path d="M8 3v4M16 3v4"/>',
        'lock'    => '<rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
        'building'=> '<path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/><path d="M3 21h18"/><path d="M9 7h2M9 11h2M9 15h2M13 7h2M13 11h2M13 15h2"/>',
        'ruble'   => '<path d="M8 20V4h6a4.5 4.5 0 0 1 0 9H8"/><path d="M6 13h8"/>',
        'map'     => '<path d="M9 3 3 5.5v15L9 18l6 3 6-2.5v-15L15 6 9 3Z"/><path d="M9 3v15M15 6v15"/>',
        'star'    => '<path d="m12 3 2.7 5.8 6.3.8-4.6 4.3 1.2 6.1L12 17l-5.6 3 1.2-6.1L3 9.6l6.3-.8L12 3Z"/>',
    ];
@endphp
<svg xmlns="http://www.w3.org/2000/svg"
     width="{{ $size ?? 18 }}" height="{{ $size ?? 18 }}" viewBox="0 0 24 24"
     fill="none" stroke="currentColor" stroke-width="1.8"
     stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true">{!! $nkIcons[$name] ?? '' !!}</svg>
