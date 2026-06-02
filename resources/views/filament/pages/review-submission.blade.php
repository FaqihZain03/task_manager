<div style="padding:24px;font-family:inherit">

    {{-- Back --}}
    <a href="{{ \App\Filament\Pages\SubmissionList::getUrl() }}"
        style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#64748b;text-decoration:none;margin-bottom:16px">
        ← Back to Submissions
    </a>

    <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin:0 0 20px 0">
        Review: {{ $this->assignment->task->title ?? '-' }}
    </h1>

    <div style="display:grid;grid-template-columns:1fr 300px;gap:16px">

        {{-- LEFT --}}
        <div style="display:flex;flex-direction:column;gap:16px">

            {{-- Task Description --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 10px 0">Task Description</h3>
                <p style="font-size:13px;color:#64748b;margin:0;line-height:1.6">
                    {{ $this->assignment->task->description ?? '-' }}
                </p>
            </div>

            {{-- Review Component --}}
            @livewire('review-submission', ['assignment' => $this->assignment])

            {{-- Comments --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">
                    Komentar ({{ $this->assignment->comments->count() }})
                </h3>
                <div style="display:flex;flex-direction:column;gap:10px">
                    @forelse($this->assignment->comments as $c)
                    <div style="display:flex;gap:10px;align-items:flex-start">
                        <div style="width:32px;height:32px;border-radius:50%;background:#6366f1;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0">
                            {{ strtoupper(substr($c->user->name, 0, 1)) }}
                        </div>
                        <div style="flex:1;background:#f8fafc;border-radius:8px;padding:10px 12px">
                            <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                                <span style="font-size:12px;font-weight:600;color:#374151">{{ $c->user->name }}</span>
                                <span style="font-size:11px;color:#94a3b8">{{ $c->created_at->diffForHumans() }}</span>
                            </div>
                            <p style="font-size:13px;color:#64748b;margin:0">{{ $c->comment }}</p>
                        </div>
                    </div>
                    @empty
                    <p style="font-size:12px;color:#94a3b8;text-align:center">Belum ada komentar</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- RIGHT --}}
        <div style="display:flex;flex-direction:column;gap:16px">

            {{-- Employee Info --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 12px 0">Info Employee</h3>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                    <div style="width:36px;height:36px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#6366f1">
                        {{ strtoupper(substr($this->assignment->user->name ?? 'E', 0, 1)) }}
                    </div>
                    <div>
                        <p style="font-size:13px;font-weight:500;color:#374151;margin:0">{{ $this->assignment->user->name ?? '-' }}</p>
                        <p style="font-size:11px;color:#94a3b8;margin:0">{{ $this->assignment->user->email ?? '-' }}</p>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <div style="display:flex;justify-content:space-between">
                        <span style="font-size:12px;color:#94a3b8">Due Date</span>
                        <span style="font-size:12px;font-weight:500;color:#374151">
                            {{ $this->assignment->task->due_date?->format('d M Y') ?? '-' }}
                        </span>
                    </div>
                    <div style="display:flex;justify-content:space-between">
                        <span style="font-size:12px;color:#94a3b8">Progress</span>
                        <span style="font-size:12px;font-weight:500;color:#374151">
                            {{ $this->assignment->progress_percentage }}%
                        </span>
                    </div>
                    <div style="display:flex;justify-content:space-between">
                        <span style="font-size:12px;color:#94a3b8">Submitted</span>
                        <span style="font-size:12px;font-weight:500;color:#374151">
                            {{ $this->assignment->submitted_at?->format('d M Y') ?? 'Belum' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Current Status --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 12px 0">Status</h3>
                @php
                    $reviewColors = [
                        'pending'  => ['bg'=>'#fef9c3','color'=>'#ca8a04'],
                        'approved' => ['bg'=>'#dcfce7','color'=>'#16a34a'],
                        'rejected' => ['bg'=>'#fee2e2','color'=>'#dc2626'],
                    ];
                    $rc = $reviewColors[$this->assignment->review_status] ?? ['bg'=>'#f1f5f9','color'=>'#64748b'];
                @endphp
                <div style="background:{{ $rc['bg'] }};border-radius:8px;padding:12px;text-align:center">
                    <p style="font-size:13px;font-weight:600;color:{{ $rc['color'] }};margin:0">
                        {{ ucfirst($this->assignment->review_status) }}
                    </p>
                    <p style="font-size:11px;color:{{ $rc['color'] }};margin:4px 0 0 0;opacity:0.7">Review Status</p>
                </div>
            </div>

        </div>
    </div>
</div>