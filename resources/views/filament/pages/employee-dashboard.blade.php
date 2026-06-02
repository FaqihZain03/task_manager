<div style="padding:24px;font-family:inherit">

    <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin:0 0 20px 0">
        Hi, {{ auth()->user()->name }}! 👋
    </h1>

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px">

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Total Task</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['totalTasks'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Semua tugasmu</p>
                </div>
                <svg style="width:18px;height:18px;color:#818cf8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Selesai</p>
                    <p style="font-size:28px;font-weight:700;color:#22c55e;margin:4px 0">{{ $this->stats['doneTasks'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Task completed</p>
                </div>
                <svg style="width:18px;height:18px;color:#4ade80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Waiting Review</p>
                    <p style="font-size:28px;font-weight:700;color:#f59e0b;margin:4px 0">{{ $this->stats['waitingReview'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Menunggu manager</p>
                </div>
                <svg style="width:18px;height:18px;color:#f59e0b" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Perlu Revisi</p>
                    <p style="font-size:28px;font-weight:700;color:#ef4444;margin:4px 0">{{ $this->stats['needRevision'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Ditolak manager</p>
                </div>
                <svg style="width:18px;height:18px;color:#ef4444" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- Revision Alert --}}
    @if(count($this->stats['revisionTasks']) > 0)
    <div style="background:#fff;border:2px solid #ef4444;border-radius:10px;padding:20px;margin-bottom:16px">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px">
            <span style="font-size:18px">⚠️</span>
            <h3 style="font-size:14px;font-weight:700;color:#dc2626;margin:0">
                Task Perlu Direvisi — Segera Perbaiki!
            </h3>
        </div>

        <div style="display:flex;flex-direction:column;gap:10px">
            @foreach($this->stats['revisionTasks'] as $rev)
            <div style="background:#fef2f2;border:1px solid #fca5a5;border-radius:8px;padding:14px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px">
                    <div>
                        <p style="font-size:13px;font-weight:600;color:#1e293b;margin:0">
                            {{ $rev['task']['title'] ?? '-' }}
                        </p>
                        <p style="font-size:11px;color:#94a3b8;margin:4px 0 0 0">
                            Direview oleh: {{ $rev['reviewed_by']['name'] ?? 'Manager' }} ·
                            {{ $rev['reviewed_at'] ? \Carbon\Carbon::parse($rev['reviewed_at'])->format('d M Y, H:i') : '-' }}
                        </p>
                    </div>
                    <span style="font-size:10px;font-weight:700;background:#ef4444;color:#fff;padding:2px 10px;border-radius:4px;flex-shrink:0">
                        Ditolak
                    </span>
                </div>

                {{-- Catatan Revisi --}}
                @if(!empty($rev['review_note']))
                <div style="background:#fff;border:1px solid #fca5a5;border-radius:6px;padding:10px;margin-bottom:10px">
                    <p style="font-size:11px;font-weight:600;color:#dc2626;margin:0 0 4px 0">📝 Catatan dari Manager:</p>
                    <p style="font-size:13px;color:#374151;margin:0">{{ $rev['review_note'] }}</p>
                </div>
                @endif

                <a href="{{ \App\Filament\Pages\TaskDetail::getUrl(['assignment' => $rev['id']]) }}"
                    style="display:inline-flex;align-items:center;gap:6px;background:#ef4444;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;text-decoration:none">
                    Kerjakan Revisi →
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Recent Tasks --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0">Task Terbaru</h3>
            <a href="{{ \App\Filament\Pages\MyTasks::getUrl() }}"
                style="font-size:12px;color:#3b82f6;text-decoration:none;font-weight:500">
                Lihat Semua →
            </a>
        </div>

        <div style="display:flex;flex-direction:column;gap:10px">
            @forelse($this->stats['recentTasks'] as $assignment)
            @php
                $statusMap = [
                    'not_started'      => ['label'=>'Not Started', 'bg'=>'#f1f5f9','color'=>'#64748b'],
                    'on_progress'      => ['label'=>'In Progress', 'bg'=>'#dbeafe','color'=>'#2563eb'],
                    'waiting_revision' => ['label'=>'Waiting Review','bg'=>'#fef9c3','color'=>'#ca8a04'],
                    'revision'         => ['label'=>'Need Revision','bg'=>'#fee2e2','color'=>'#dc2626'],
                    'done'             => ['label'=>'Done',         'bg'=>'#dcfce7','color'=>'#16a34a'],
                ];
                $sc = $statusMap[$assignment['status']] ?? ['label'=>$assignment['status'],'bg'=>'#f1f5f9','color'=>'#64748b'];
            @endphp
            <a href="{{ \App\Filament\Pages\TaskDetail::getUrl(['assignment' => $assignment['id']]) }}"
                style="display:flex;align-items:center;gap:12px;padding:12px;border:1px solid #f1f5f9;border-radius:8px;text-decoration:none;background:#fafafa"
                onmouseover="this.style.background='#f0f9ff'"
                onmouseout="this.style.background='#fafafa'">

                <div style="width:36px;height:36px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#6366f1;flex-shrink:0">
                    {{ strtoupper(substr($assignment['task']['title'] ?? 'T', 0, 1)) }}
                </div>

                <div style="flex:1;min-width:0">
                    <p style="font-size:13px;font-weight:600;color:#1e293b;margin:0">
                        {{ $assignment['task']['title'] ?? '-' }}
                    </p>
                    <p style="font-size:11px;color:#94a3b8;margin:2px 0 0 0">
                        Due: {{ $assignment['task']['due_date'] ?? '-' }}
                    </p>
                </div>

                <span style="font-size:11px;font-weight:600;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:3px 10px;border-radius:4px;flex-shrink:0">
                    {{ $sc['label'] }}
                </span>

                <div style="width:80px;flex-shrink:0">
                    <div style="background:#f1f5f9;border-radius:999px;height:5px">
                        <div style="background:#3b82f6;height:5px;border-radius:999px;width:{{ $assignment['progress_percentage'] }}%"></div>
                    </div>
                    <p style="font-size:10px;color:#94a3b8;text-align:right;margin:2px 0 0 0">{{ $assignment['progress_percentage'] }}%</p>
                </div>

            </a>
            @empty
            <p style="font-size:13px;color:#94a3b8;text-align:center;padding:20px 0">Belum ada task</p>
            @endforelse
        </div>
    </div>

</div>