<div style="padding:24px;font-family:inherit">

    <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin-bottom:16px">Dashboard</h1>

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px">

        {{-- Total Users --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Total Users</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['totalUsers'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">
                        {{ $this->stats['adminCount'] }} Admin ·
                        {{ $this->stats['managerCount'] }} Manager ·
                        {{ $this->stats['employeeCount'] }} Employee
                    </p>
                </div>
                <svg style="width:18px;height:18px;color:#60a5fa;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>

        {{-- Total Task --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Total Task</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['totalTasks'] }}</p>
                    <p style="font-size:11px;color:#22c55e;margin:0;font-weight:600">↑ +12% from last month</p>
                </div>
                <svg style="width:18px;height:18px;color:#818cf8;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
            </div>
        </div>

        {{-- Completion Rate --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Completion rate</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['completionRate'] }}%</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">
                        {{ $this->stats['completedTasks'] }} completed · {{ $this->stats['inProgressTasks'] }} in progress
                    </p>
                </div>
                <svg style="width:18px;height:18px;color:#4ade80;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Active Projects --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Active Projects</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['inProgressTasks'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">{{ $this->stats['totalTasks'] }} total task</p>
                </div>
                <svg style="width:18px;height:18px;color:#c084fc;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- Middle Row --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">

        {{-- Task Status Overview --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
            <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">Task Status Overview</h3>

            <div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                    <span style="font-size:12px;color:#16a34a;font-weight:500">Completed</span>
                    <span style="font-size:12px;color:#94a3b8">{{ $this->stats['completedTasks'] }} Task</span>
                </div>
                <div style="background:#f1f5f9;border-radius:999px;height:6px">
                    <div style="background:#22c55e;height:6px;border-radius:999px;width:{{ $this->stats['totalTasks'] > 0 ? ($this->stats['completedTasks']/$this->stats['totalTasks'])*100 : 0 }}%"></div>
                </div>
            </div>

            <div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                    <span style="font-size:12px;color:#2563eb;font-weight:500">In Progress</span>
                    <span style="font-size:12px;color:#94a3b8">{{ $this->stats['inProgressTasks'] }} Task</span>
                </div>
                <div style="background:#f1f5f9;border-radius:999px;height:6px">
                    <div style="background:#3b82f6;height:6px;border-radius:999px;width:{{ $this->stats['totalTasks'] > 0 ? ($this->stats['inProgressTasks']/$this->stats['totalTasks'])*100 : 0 }}%"></div>
                </div>
            </div>

            <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                    <span style="font-size:12px;color:#64748b;font-weight:500">To Do</span>
                    <span style="font-size:12px;color:#94a3b8">{{ $this->stats['pendingTasks'] }} Task</span>
                </div>
                <div style="background:#f1f5f9;border-radius:999px;height:6px">
                    <div style="background:#94a3b8;height:6px;border-radius:999px;width:{{ $this->stats['totalTasks'] > 0 ? ($this->stats['pendingTasks']/$this->stats['totalTasks'])*100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        {{-- Task Requiring Attention --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
            <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">Task Requiring Attention</h3>
            <div style="display:flex;flex-direction:column;gap:8px">
                @forelse($this->stats['urgentTasks'] as $task)
                <div style="display:flex;justify-content:space-between;align-items:center;background:#fffbeb;border-radius:8px;padding:10px 12px">
                    <div>
                        <p style="font-size:13px;font-weight:500;color:#374151;margin:0">{{ $task['title'] }}</p>
                        <p style="font-size:11px;color:#94a3b8;margin:2px 0 0 0">Due : {{ $task['due_date'] ?? '-' }}</p>
                    </div>
                    <span style="font-size:11px;font-weight:700;background:#ef4444;color:#fff;padding:2px 10px;border-radius:4px;flex-shrink:0;margin-left:8px">High</span>
                </div>
                @empty
                <p style="font-size:12px;color:#94a3b8;text-align:center;padding:24px 0">Tidak ada task mendesak</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Bottom Row --}}
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:12px">

        {{-- Recent System Activity --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0">Recent System Activity</h3>
                <span style="font-size:12px;color:#94a3b8">View All →</span>
            </div>
            <div style="display:flex;flex-direction:column;gap:12px">
                @forelse($this->stats['recentLogs'] as $log)
                <div style="display:flex;gap:10px;align-items:flex-start">
                    <div style="width:28px;height:28px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg style="width:14px;height:14px;color:#3b82f6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p style="font-size:12px;color:#374151;margin:0">
                            <strong>{{ $log['user']['name'] ?? 'System' }}</strong>
                            <span style="color:#64748b"> {{ $log['action'] }}</span>
                            @if(!empty($log['description']))
                            <span style="color:#3b82f6"> "{{ \Illuminate\Support\Str::limit($log['description'], 30) }}"</span>
                            @endif
                        </p>
                        <p style="font-size:11px;color:#94a3b8;margin:2px 0 0 0">{{ \Carbon\Carbon::parse($log['created_at'])->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p style="font-size:12px;color:#94a3b8;text-align:center;padding:24px 0">Belum ada aktivitas</p>
                @endforelse
            </div>
        </div>

        {{-- Active Users --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
            <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 12px 0">Active Users</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;font-size:11px;color:#94a3b8;font-weight:500;text-transform:uppercase;border-bottom:1px solid #f1f5f9;padding-bottom:8px;margin-bottom:8px">
                <span>Users</span>
                <span>Last Active</span>
            </div>
            <div style="display:flex;flex-direction:column;gap:10px">
                @foreach($this->stats['activeUsers'] as $u)
                <div style="display:grid;grid-template-columns:1fr 1fr;align-items:center">
                    <div style="display:flex;align-items:center;gap:8px">
                        <div style="width:28px;height:28px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <svg style="width:14px;height:14px;color:#94a3b8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <span style="font-size:12px;font-weight:500;color:#374151">{{ $u['name'] }}</span>
                    </div>
                    <span style="font-size:11px;color:#94a3b8">{{ \Carbon\Carbon::parse($u['updated_at'])->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</div>