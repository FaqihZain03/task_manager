<div style="padding:24px;font-family:inherit">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin:0">All Task</h1>
    </div>

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px">
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;text-align:center">
            <p style="font-size:28px;font-weight:700;color:#1e293b;margin:0">{{ $this->taskStats['total'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">Total Task</p>
        </div>
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;text-align:center">
            <p style="font-size:28px;font-weight:700;color:#1e293b;margin:0">{{ $this->taskStats['todo'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">To Do</p>
        </div>
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;text-align:center">
            <p style="font-size:28px;font-weight:700;color:#3b82f6;margin:0">{{ $this->taskStats['in_progress'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">In Progress</p>
        </div>
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;text-align:center">
            <p style="font-size:28px;font-weight:700;color:#22c55e;margin:0">{{ $this->taskStats['completed'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">Completed</p>
        </div>
    </div>

    {{-- Task List --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
        <div style="display:flex;flex-direction:column;gap:12px">
            @forelse($this->taskStats['assignments'] as $assignment)
            <a href="{{ \App\Filament\Pages\TaskDetail::getUrl(['assignment' => $assignment->id]) }}"
                style="display:flex;align-items:center;gap:16px;padding:16px;border:1px solid #f1f5f9;border-radius:10px;text-decoration:none;background:#fafafa"
                onmouseover="this.style.background='#f0f9ff';this.style.borderColor='#bae6fd'"
                onmouseout="this.style.background='#fafafa';this.style.borderColor='#f1f5f9'">

                {{-- Avatar --}}
                <div style="width:40px;height:40px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#6366f1;flex-shrink:0">
                    {{ strtoupper(substr($assignment->task->title ?? 'T', 0, 1)) }}
                </div>

                {{-- Task Info --}}
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
                        <p style="font-size:14px;font-weight:600;color:#1e293b;margin:0">{{ $assignment->task->title ?? '-' }}</p>
                        <span style="font-size:10px;font-weight:700;background:#ef4444;color:#fff;padding:2px 8px;border-radius:4px">High</span>
                        @php
                            $statusColors = [
                                'not_started'      => ['bg'=>'#f1f5f9','color'=>'#64748b','label'=>'To Do'],
                                'on_progress'      => ['bg'=>'#dbeafe','color'=>'#2563eb','label'=>'In Progress'],
                                'waiting_revision' => ['bg'=>'#fef9c3','color'=>'#ca8a04','label'=>'Waiting Revision'],
                                'revision'         => ['bg'=>'#ffedd5','color'=>'#ea580c','label'=>'Revision'],
                                'done'             => ['bg'=>'#dcfce7','color'=>'#16a34a','label'=>'Done'],
                            ];
                            $sc = $statusColors[$assignment->status] ?? ['bg'=>'#f1f5f9','color'=>'#64748b','label'=>'Unknown'];
                        @endphp
                        <span style="font-size:10px;font-weight:600;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:2px 10px;border-radius:4px">
                            {{ $sc['label'] }}
                        </span>
                    </div>
                    <p style="font-size:12px;color:#94a3b8;margin:0 0 8px 0">
                        {{ \Illuminate\Support\Str::limit($assignment->task->description ?? '', 80) }}
                    </p>
                    <div style="display:flex;align-items:center;gap:16px">
                        <span style="font-size:11px;color:#94a3b8">👤 {{ $assignment->assignedBy->name ?? '-' }}</span>
                        <span style="font-size:11px;color:#94a3b8">📅 Due: {{ $assignment->task->due_date?->format('M d, Y') ?? '-' }}</span>
                    </div>
                </div>

                {{-- Progress --}}
                <div style="width:120px;flex-shrink:0">
                    <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                        <span style="font-size:11px;color:#94a3b8">Progress</span>
                        <span style="font-size:11px;font-weight:600;color:#374151">{{ $assignment->progress_percentage }}%</span>
                    </div>
                    <div style="background:#f1f5f9;border-radius:999px;height:6px">
                        @php $pColor = $assignment->progress_percentage == 100 ? '#22c55e' : ($assignment->progress_percentage > 50 ? '#3b82f6' : '#94a3b8'); @endphp
                        <div style="background:{{ $pColor }};height:6px;border-radius:999px;width:{{ $assignment->progress_percentage }}%"></div>
                    </div>
                </div>

            </a>
            @empty
            <div style="text-align:center;padding:40px 0">
                <p style="font-size:14px;color:#94a3b8">Belum ada task yang di-assign</p>
            </div>
            @endforelse
        </div>
    </div>

</div>