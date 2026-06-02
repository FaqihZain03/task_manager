<div style="font-family:inherit;display:flex;flex-direction:column;gap:16px">

    {{-- Update Profile --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:24px">
        <h3 style="font-size:14px;font-weight:600;color:#374151;margin:0 0 20px 0">Informasi Profil</h3>

        @if(session('profileSuccess'))
        <div style="background:#dcfce7;border:1px solid #86efac;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:13px;color:#16a34a">
            ✓ {{ session('profileSuccess') }}
        </div>
        @endif

        <div style="margin-bottom:14px">
            <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">Nama Lengkap</label>
            <input type="text" wire:model="name"
                style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:9px 12px;font-size:13px;color:#374151;box-sizing:border-box">
            @error('name') <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:20px">
            <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">Email</label>
            <input type="email" wire:model="email"
                style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:9px 12px;font-size:13px;color:#374151;box-sizing:border-box">
            @error('email') <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <button wire:click="updateProfile"
            style="background:#3b82f6;color:#fff;border:none;border-radius:8px;padding:9px 20px;font-size:13px;font-weight:600;cursor:pointer">
            Simpan Perubahan
        </button>
    </div>

    {{-- Update Password --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:24px">
        <h3 style="font-size:14px;font-weight:600;color:#374151;margin:0 0 20px 0">Ganti Password</h3>

        @if(session('passwordSuccess'))
        <div style="background:#dcfce7;border:1px solid #86efac;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:13px;color:#16a34a">
            ✓ {{ session('passwordSuccess') }}
        </div>
        @endif

        <div style="margin-bottom:14px">
            <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">Password Saat Ini</label>
            <input type="password" wire:model="currentPassword"
                style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:9px 12px;font-size:13px;color:#374151;box-sizing:border-box">
            @error('currentPassword') <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:14px">
            <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">Password Baru</label>
            <input type="password" wire:model="newPassword"
                style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:9px 12px;font-size:13px;color:#374151;box-sizing:border-box">
            @error('newPassword') <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:20px">
            <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">Konfirmasi Password Baru</label>
            <input type="password" wire:model="confirmPassword"
                style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:9px 12px;font-size:13px;color:#374151;box-sizing:border-box">
            @error('confirmPassword') <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <button wire:click="updatePassword"
            style="background:#dc2626;color:#fff;border:none;border-radius:8px;padding:9px 20px;font-size:13px;font-weight:600;cursor:pointer">
            Ganti Password
        </button>
    </div>

</div>