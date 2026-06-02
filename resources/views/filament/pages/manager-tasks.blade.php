<div style="padding:24px;font-family:inherit">

    {{-- Header --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin:0">All Task</h1>
        @if(auth()->user()->hasAnyRole(['Admin','Manager']))
        <a href="{{ \App\Filament\Resources\Tasks\TaskResource::getUrl('create') }}"
            style="background:#3b82f6;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
            + Create task
        </a>
        @endif
    </div>

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px">
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <p style="font-size:28px;font-weight:700;color:#1e293b;margin:0">{{ $this->taskStats['total'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">Total Task</p>
        </div>
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <p style="font-size:28px;font-weight:700;color:#1e293b;margin:0">{{ $this->taskStats['todo'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">To Do</p>
        </div>
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <p style="font-size:28px;font-weight:700;color:#3b82f6;margin:0">{{ $this->taskStats['in_progress'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">In Progress</p>
        </div>
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <p style="font-size:28px;font-weight:700;color:#22c55e;margin:0">{{ $this->taskStats['completed'] }}</p>
            <p style="font-size:12px;color:#94a3b8;margin:4px 0 0 0">Completed</p>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:16px">
        <p style="font-size:12px;font-weight:600;color:#374151;margin:0 0 10px 0">Search & Filters</p>
        <div style="display:flex;gap:10px;align-items:center">
            <div style="flex:1;position:relative">
                <input type="text" wire:model.live="search"
                    placeholder="Search tasks..."
                    style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px 8px 32px;font-size:13px;color:#374151;box-sizing:border-box">
                <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#94a3b8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <select wire:model.live="filterStatus"
                style="border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:13px;color:#374151;background:#fff;min-width:140px">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
    </div>

    {{-- Task List --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
        <div style="display:flex;flex-direction:column;gap:10px">
            @forelse($this->tasks as $task)
            @php
                $statusMap = [
                    'pending'     => ['label'=>'To Do',       'bg'=>'#f1f5f9','color'=>'#64748b'],
                    'in_progress' => ['label'=>'In Progress', 'bg'=>'#dbeafe','color'=>'#2563eb'],
                    'completed'   => ['label'=>'Done',        'bg'=>'#dcfce7','color'=>'#16a34a'],
                    'cancelled'   => ['label'=>'Cancelled',   'bg'=>'#fee2e2','color'=>'#dc2626'],
                ];
                $sc = $statusMap[$task['status']] ?? ['label'=>$task['status'],'bg'=>'#f1f5f9','color'=>'#64748b'];

                $assignedUser = $task['assignments'][0]['user']['name'] ?? '-';
                $progress = $task['assignments'][0]['progress_percentage'] ?? 0;
                $progressColor = $progress == 100 ? '#22c55e' : ($progress > 50 ? '#3b82f6' : '#94a3b8');
            @endphp

            <div style="display:flex;align-items:center;gap:14px;padding:14px;border:1px solid #f1f5f9;border-radius:10px;background:#fafafa">

                {{-- Avatar --}}
                <div style="width:40px;height:40px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#6366f1;flex-shrink:0">
                    {{ strtoupper(substr($task['title'], 0, 1)) }}
                </div>

                {{-- Task Info --}}
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
                        <p style="font-size:14px;font-weight:600;color:#1e293b;margin:0">{{ $task['title'] }}</p>
                        <span style="font-size:10px;font-weight:700;background:#ef4444;color:#fff;padding:2px 8px;border-radius:4px">High</span>
                        <span style="font-size:10px;font-weight:600;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:2px 10px;border-radius:4px">
                            {{ $sc['label'] }}
                        </span>
                    </div>
                    <p style="font-size:12px;color:#94a3b8;margin:0 0 6px 0">
                        {{ \Illuminate\Support\Str::limit($task['description'] ?? '', 80) }}
                    </p>
                    <div style="display:flex;align-items:center;gap:16px">
                        <span style="font-size:11px;color:#94a3b8">👤 {{ $assignedUser }}</span>
                        <span style="font-size:11px;color:#94a3b8">📅 Due: {{ $task['due_date'] ?? '-' }}</span>
                    </div>
                </div>

                {{-- Progress --}}
                <div style="width:100px;flex-shrink:0">
                    <div style="display:flex;justify-content:flex-end;margin-bottom:4px">
                        <span style="font-size:11px;font-weight:600;color:#374151">{{ $progress }}%</span>
                    </div>
                    <div style="background:#f1f5f9;border-radius:999px;height:6px">
                        <div style="background:{{ $progressColor }};height:6px;border-radius:999px;width:{{ $progress }}%"></div>
                    </div>
                </div>

                {{-- Actions --}}
                <div style="display:flex;gap:6px;flex-shrink:0">
                    <a href="{{ \App\Filament\Resources\Tasks\TaskResource::getUrl('edit', ['record' => $task['id']]) }}"
                        style="background:#f1f5f9;border:none;border-radius:6px;padding:6px 10px;font-size:12px;color:#374151;text-decoration:none;font-weight:500">
                        Edit
                    </a>
                    @if(auth()->user()->hasRole('Admin'))
                    <button wire:click="deleteTask({{ $task['id'] }})"
                        wire:confirm="Yakin ingin menghapus task ini?"
                        style="background:#fee2e2;border:none;border-radius:6px;padding:6px 10px;font-size:12px;color:#dc2626;cursor:pointer;font-weight:500">
                        Hapus
                    </button>
                    @endif
                </div>

            </div>
            @empty
            <div style="text-align:center;padding:40px 0">
                <p style="font-size:14px;color:#94a3b8">Tidak ada task ditemukan</p>
            </div>
            @endforelse
        </div>
    </div>

</div>