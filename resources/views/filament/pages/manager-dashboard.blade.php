<div style="padding:24px;font-family:inherit">

    {{-- Header --}}
    <h1 style="font-size:20px;font-weight:700;color:#1e293b;margin:0 0 20px 0">Manager Dashboard</h1>

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px">

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Total Task</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['totalTasks'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">{{ $this->stats['pendingTasks'] }} pending</p>
                </div>
                <svg style="width:18px;height:18px;color:#818cf8;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Completion Rate</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['completionRate'] }}%</p>
                    <p style="font-size:11px;color:#22c55e;margin:0;font-weight:600">↑ {{ $this->stats['completedTasks'] }} selesai</p>
                </div>
                <svg style="width:18px;height:18px;color:#4ade80;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Total Assignment</p>
                    <p style="font-size:28px;font-weight:700;color:#1e293b;margin:4px 0">{{ $this->stats['totalAssignments'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">{{ $this->stats['totalEmployees'] }} employee</p>
                </div>
                <svg style="width:18px;height:18px;color:#60a5fa;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Waiting Review</p>
                    <p style="font-size:28px;font-weight:700;color:#f59e0b;margin:4px 0">{{ $this->stats['waitingReview'] }}</p>
                    <p style="font-size:11px;color:#94a3b8;margin:0">Perlu direview</p>
                </div>
                <svg style="width:18px;height:18px;color:#f59e0b;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- Middle Row --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">

        {{-- Task Status Overview --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
            <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">Task Status Overview</h3>
            <div style="display:flex;flex-direction:column;gap:14px">
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                        <span style="font-size:12px;color:#16a34a;font-weight:500">Completed</span>
                        <span style="font-size:12px;color:#94a3b8">{{ $this->stats['completedTasks'] }} Task</span>
                    </div>
                    <div style="background:#f1f5f9;border-radius:999px;height:6px">
                        <div style="background:#22c55e;height:6px;border-radius:999px;width:{{ $this->stats['totalTasks'] > 0 ? ($this->stats['completedTasks']/$this->stats['totalTasks'])*100 : 0 }}%"></div>
                    </div>
                </div>
                <div>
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
                <p style="font-size:12px;color:#94a3b8;text-align:center;padding:20px 0">Tidak ada task mendesak</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Bottom Row --}}
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:12px">

        {{-- Recent Activity --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
            <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">Recent System Activity</h3>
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
                        <p style="font-size:11px;color:#94a3b8;margin:2px 0 0 0">
                            {{ \Carbon\Carbon::parse($log['created_at'])->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <p style="font-size:12px;color:#94a3b8;text-align:center;padding:20px 0">Belum ada aktivitas</p>
                @endforelse
            </div>
        </div>

        {{-- Waiting Review --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0">Submission Terbaru</h3>
                <a href="{{ \App\Filament\Pages\SubmissionList::getUrl() }}"
                    style="font-size:11px;color:#3b82f6;text-decoration:none;font-weight:500">
                    View All →
                </a>
            </div>
            <div style="display:flex;flex-direction:column;gap:10px">
                @forelse($this->stats['recentSubmissions'] as $sub)
                <div style="border:1px solid #f1f5f9;border-radius:8px;padding:10px 12px">
                    <p style="font-size:12px;font-weight:600;color:#374151;margin:0">
                        {{ $sub['task']['title'] ?? '-' }}
                    </p>
                    <p style="font-size:11px;color:#94a3b8;margin:4px 0 6px 0">
                        👤 {{ $sub['user']['name'] ?? '-' }}
                    </p>
                    <a href="{{ \App\Filament\Pages\ReviewSubmission::getUrl(['assignment' => $sub['id']]) }}"
                        style="font-size:11px;color:#fff;background:#f59e0b;padding:3px 10px;border-radius:4px;text-decoration:none;font-weight:600">
                        Review →
                    </a>
                </div>
                @empty
                <p style="font-size:12px;color:#94a3b8;text-align:center;padding:20px 0">
                    Tidak ada submission baru
                </p>
                @endforelse
            </div>
        </div>

    </div>

</div>