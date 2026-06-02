<div style="padding:24px;font-family:inherit;max-width:600px">
    <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin:0 0 24px 0">Profile Saya</h1>

    {{-- Avatar --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px;margin-bottom:16px;display:flex;align-items:center;gap:16px">
        <div style="width:60px;height:60px;border-radius:50%;background:#3b82f6;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:#fff;flex-shrink:0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <p style="font-size:16px;font-weight:600;color:#1e293b;margin:0">{{ auth()->user()->name }}</p>
            <p style="font-size:13px;color:#94a3b8;margin:4px 0 0 0">{{ auth()->user()->email }}</p>
            <span style="font-size:11px;font-weight:600;background:#dbeafe;color:#2563eb;padding:2px 10px;border-radius:4px;display:inline-block;margin-top:6px">
                {{ auth()->user()->getRoleNames()->first() ?? '-' }}
            </span>
        </div>
    </div>

    @livewire('profile-form')
</div>