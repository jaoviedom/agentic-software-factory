@props([
    'items' => [],
    'userName' => 'Ing. Carlos Mendoza',
    'userRole' => 'Instructor',
    'userInitials' => 'CM',
])

<nav aria-label="Navegación principal" class="bg-upqua-surface border-b border-upqua-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <a href="/" class="flex items-center gap-2.5 shrink-0">
                <svg width="32" height="32" viewBox="0 0 34 34" fill="none" aria-hidden="true">
                    <rect width="34" height="34" rx="9" fill="#39A900" />
                    <path d="M7.5 17C10.2 12.2 13.4 10 17 10C20.6 10 23.8 12.2 26.5 17C23.8 21.8 20.6 24 17 24C13.4 24 10.2 21.8 7.5 17Z" stroke="#FFFFFF" stroke-width="2" />
                    <rect x="14" y="14" width="6" height="6" rx="1.5" fill="#FFFFFF" />
                </svg>
                <span class="text-base font-bold text-upqua-ink tracking-tight">Upqua</span>
            </a>

            <ul class="hidden md:flex items-center gap-1">
                @foreach ($items as $item)
                    <li>
                        <a
                            href="{{ $item['href'] ?? '#' }}"
                            @if(!empty($item['active'])) aria-current="page" @endif
                            class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ !empty($item['active']) ? 'bg-upqua-brand-soft text-upqua-brand font-semibold' : 'text-upqua-muted hover:text-upqua-ink hover:bg-upqua-canvas' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex items-center gap-3">
            {{ $actions ?? '' }}
            <x-avatar :initials="$userInitials" :name="$userName" status="online" size="sm" />
            <div class="hidden sm:block leading-tight">
                <p class="text-xs font-semibold text-upqua-ink">{{ $userName }}</p>
                <p class="text-[11px] text-upqua-muted">{{ $userRole }}</p>
            </div>
        </div>
    </div>
</nav>
