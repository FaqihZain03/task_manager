<div style="position:relative;font-family:inherit" x-data="{ open: false }">

    {{-- Bell Icon --}}
    <button @click="open = !open"
        style="position:relative;background:none;border:none;cursor:pointer;padding:8px;border-radius:8px;display:flex;align-items:center">
        <svg style="width:20px;height:20px;color:#64748b" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
        <span style="position:absolute;top:4px;right:4px;background:#ef4444;color:#fff;font-size:10px;font-weight:700;min-width:16px;height:16px;border-radius:999px;display:flex;align-items:center;justify-content:center;padding:0 4px">
            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
        </span>
        @endif
    </button>

    {{-- Dropdown --}}
    <div x-show="open" @click.outside="open = false"
        style="position:absolute;right:0;top:calc(100% + 8px);width:320px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.1);z-index:9999">

        {{-- Header --}}
        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid #f1f5f9">
            <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0">
                Notifikasi
                @if($unreadCount > 0)
                <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:999px;margin-left:4px">
                    {{ $unreadCount }}
                </span>
                @endif
            </h3>
            @if($unreadCount > 0)
            <button wire:click="markAllAsRead"
                style="font-size:11px;color:#3b82f6;background:none;border:none;cursor:pointer;font-weight:500">
                Tandai semua dibaca
            </button>
            @endif
        </div>

        {{-- Notification List --}}
        <div style="max-height:360px;overflow-y:auto">
            @forelse($notifications as $notif)
            @php
                $typeColors = [
                    'info'    => ['border'=>'#3b82f6','bg'=>'#eff6ff'],
                    'success' => ['border'=>'#22c55e','bg'=>'#f0fdf4'],
                    'warning' => ['border'=>'#f59e0b','bg'=>'#fffbeb'],
                    'danger'  => ['border'=>'#ef4444','bg'=>'#fef2f2'],
                ];
                $tc = $typeColors[$notif['type']] ?? ['border'=>'#e2e8f0','bg'=>'#f8fafc'];
                $isUnread = is_null($notif['read_at']);
            @endphp

            <div wire:click="markAsRead({{ $notif['id'] }})"
                style="padding:12px 16px;border-bottom:1px solid #f8fafc;cursor:pointer;background:{{ $isUnread ? $tc['bg'] : '#fff' }};border-left:3px solid {{ $isUnread ? $tc['border'] : 'transparent' }}"
                onmouseover="this.style.background='#f8fafc'"
                onmouseout="this.style.background='{{ $isUnread ? $tc['bg'] : '#fff' }}'">

                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px">
                    <div style="flex:1;min-width:0">
                        <p style="font-size:12px;font-weight:{{ $isUnread ? '600' : '500' }};color:#374151;margin:0">
                            {{ $notif['title'] }}
                        </p>
                        <p style="font-size:11px;color:#64748b;margin:3px 0 0 0;line-height:1.5">
                            {{ $notif['message'] }}
                        </p>
                        <p style="font-size:10px;color:#94a3b8;margin:4px 0 0 0">
                            {{ \Carbon\Carbon::parse($notif['created_at'])->diffForHumans() }}
                        </p>
                    </div>
                    @if($isUnread)
                    <div style="width:8px;height:8px;border-radius:50%;background:#3b82f6;flex-shrink:0;margin-top:4px"></div>
                    @endif
                </div>

                @if($notif['url'])
                <a href="{{ $notif['url'] }}"
                    style="display:inline-block;margin-top:6px;font-size:11px;color:#3b82f6;text-decoration:none;font-weight:500">
                    Lihat Detail →
                </a>
                @endif
            </div>
            @empty
            <div style="padding:24px;text-align:center">
                <p style="font-size:13px;color:#94a3b8;margin:0">Tidak ada notifikasi</p>
            </div>
            @endforelse
        </div>

    </div>
</div>