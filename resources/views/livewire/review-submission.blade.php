<div style="font-family:inherit">

    @if(session('success'))
    <div style="background:#dcfce7;border:1px solid #86efac;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#16a34a">
        ✓ {{ session('success') }}
    </div>
    @endif

    {{-- File Submission --}}
    @if($assignment->submission_file)
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px;margin-bottom:16px">
        <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 12px 0">File Submission</h3>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px">
            <a href="{{ asset('storage/' . $assignment->submission_file) }}" target="_blank"
                style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#3b82f6;text-decoration:none;font-weight:500;background:#eff6ff;padding:8px 14px;border-radius:8px">
                📎 Download File Submission
            </a>
            <span style="font-size:12px;color:#94a3b8">
                Dikumpulkan: {{ $assignment->submitted_at?->format('d M Y, H:i') ?? '-' }}
            </span>
        </div>
        @if($assignment->submission_note)
        <div style="background:#f8fafc;border-radius:8px;padding:10px">
            <p style="font-size:12px;color:#64748b;margin:0">
                <strong>Catatan Employee:</strong> {{ $assignment->submission_note }}
            </p>
        </div>
        @endif
    </div>
    @endif

    {{-- Riwayat Review Sebelumnya --}}
    @if($assignment->reviewed_at && $assignment->review_status === 'rejected' && $assignment->status === 'waiting_revision')
    <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:16px;margin-bottom:16px">
        <p style="font-size:12px;font-weight:600;color:#ea580c;margin:0 0 6px 0">
            ⚠️ Riwayat Review Sebelumnya — Submission Baru Telah Dikirim
        </p>
        <p style="font-size:12px;color:#9a3412;margin:0">
            Catatan lama: {{ $assignment->review_note ?? '-' }}
        </p>
    </div>
    @endif

    {{-- STATUS: APPROVED --}}
    @if($assignment->review_status === 'approved')
    <div style="background:#dcfce7;border:1px solid #86efac;border-radius:10px;padding:16px">
        <div style="display:flex;align-items:center;gap:8px">
            <span style="font-size:18px">✅</span>
            <div>
                <p style="font-size:13px;font-weight:600;color:#16a34a;margin:0">Submission Disetujui — Task Selesai!</p>
                <p style="font-size:12px;color:#15803d;margin:4px 0 0 0">
                    Oleh: {{ $assignment->reviewedBy->name ?? '-' }} ·
                    {{ $assignment->reviewed_at?->format('d M Y, H:i') ?? '-' }}
                </p>
                @if($assignment->review_note)
                <p style="font-size:12px;color:#15803d;margin:4px 0 0 0">
                    Catatan: {{ $assignment->review_note }}
                </p>
                @endif
            </div>
        </div>
    </div>

    {{-- STATUS: WAITING REVISION (pending review) --}}
    @elseif($assignment->status === 'waiting_revision' && $assignment->review_status === 'pending')
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
        <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">
            Review Submission
        </h3>

        <div style="margin-bottom:14px">
            <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">
                Catatan Review <span style="color:#ef4444">(wajib jika menolak)</span>
            </label>
            <textarea wire:model="reviewNote" rows="3"
                placeholder="Tuliskan catatan review untuk employee..."
                style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-size:13px;color:#374151;resize:vertical;box-sizing:border-box"></textarea>
            @error('reviewNote')
            <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:flex;gap:10px">
            <button wire:click="approve"
                wire:confirm="Yakin ingin menyetujui submission ini?"
                style="background:#16a34a;color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:13px;font-weight:600;cursor:pointer">
                ✅ Approve
            </button>
            <button wire:click="reject"
                wire:confirm="Yakin ingin menolak submission ini?"
                style="background:#dc2626;color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:13px;font-weight:600;cursor:pointer">
                ❌ Reject
            </button>
        </div>
    </div>

    {{-- STATUS: REJECTED — Menunggu Submission Ulang --}}
    @elseif($assignment->submission_file && in_array($assignment->review_status, ['pending', 'rejected']) && $assignment->status === 'waiting_revision')
    <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;padding:16px">
        <div style="display:flex;align-items:flex-start;gap:8px">
            <span style="font-size:18px">❌</span>
            <div>
                <p style="font-size:13px;font-weight:600;color:#dc2626;margin:0">
                    Submission Ditolak — Menunggu Revisi dari Employee
                </p>
                <p style="font-size:12px;color:#b91c1c;margin:4px 0 0 0">
                    Direview oleh: {{ $assignment->reviewedBy->name ?? '-' }} ·
                    {{ $assignment->reviewed_at?->format('d M Y, H:i') ?? '-' }}
                </p>
                @if($assignment->review_note)
                <div style="background:#fff;border:1px solid #fca5a5;border-radius:6px;padding:8px;margin-top:8px">
                    <p style="font-size:12px;color:#374151;margin:0">
                        <strong>Catatan:</strong> {{ $assignment->review_note }}
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- BELUM ADA SUBMISSION --}}
    @else
    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:20px;text-align:center">
        <p style="font-size:13px;color:#94a3b8;margin:0">
            Belum ada submission dari employee
        </p>
    </div>
    @endif

</div>