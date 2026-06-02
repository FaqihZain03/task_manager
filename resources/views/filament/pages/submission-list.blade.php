<div style="padding:24px;font-family:inherit">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin:0">Review Submission</h1>
        <select wire:model.live="filterReview"
            style="border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:13px;color:#374151;background:#fff">
            <option value="">Semua Status</option>
            <option value="pending">Menunggu Review</option>
            <option value="approved">Disetujui</option>
            <option value="rejected">Ditolak</option>
        </select>
    </div>

    <div style="display:flex;flex-direction:column;gap:10px">
        @forelse($this->submissions as $submission)
        @php
            $reviewColors = [
                'pending'  => ['bg'=>'#fef9c3','color'=>'#ca8a04','label'=>'Menunggu Review'],
                'approved' => ['bg'=>'#dcfce7','color'=>'#16a34a','label'=>'Disetujui'],
                'rejected' => ['bg'=>'#fee2e2','color'=>'#dc2626','label'=>'Ditolak'],
            ];
            $rc = $reviewColors[$submission['review_status']] ?? ['bg'=>'#f1f5f9','color'=>'#64748b','label'=>'-'];
        @endphp

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;display:flex;align-items:center;gap:14px">

            {{-- Avatar --}}
            <div style="width:40px;height:40px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#6366f1;flex-shrink:0">
                {{ strtoupper(substr($submission['user']['name'] ?? 'E', 0, 1)) }}
            </div>

            {{-- Info --}}
            <div style="flex:1;min-width:0">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                    <p style="font-size:14px;font-weight:600;color:#1e293b;margin:0">
                        {{ $submission['task']['title'] ?? '-' }}
                    </p>
                    <span style="font-size:11px;font-weight:600;background:{{ $rc['bg'] }};color:{{ $rc['color'] }};padding:2px 10px;border-radius:4px">
                        {{ $rc['label'] }}
                    </span>
                </div>
                <p style="font-size:12px;color:#94a3b8;margin:0">
                    👤 {{ $submission['user']['name'] ?? '-' }} ·
                    📅 Submit: {{ $submission['submitted_at'] ? \Carbon\Carbon::parse($submission['submitted_at'])->format('d M Y') : 'Belum' }}
                </p>
            </div>

            {{-- Action --}}
            <a href="{{ \App\Filament\Pages\ReviewSubmission::getUrl(['assignment' => $submission['id']]) }}"
                style="background:#3b82f6;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;text-decoration:none;flex-shrink:0">
                Review →
            </a>

        </div>
        @empty
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:40px;text-align:center">
            <p style="font-size:14px;color:#94a3b8;margin:0">Tidak ada submission yang perlu direview</p>
        </div>
        @endforelse
    </div>

</div>