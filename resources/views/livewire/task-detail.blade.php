<div style="font-family:inherit">

    {{-- Back Button --}}
    <a href="{{ \App\Filament\Pages\MyTasks::getUrl() }}"
        style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#64748b;text-decoration:none;margin-bottom:16px">
        ← Back
    </a>

    <h1 style="font-size:22px;font-weight:700;color:#1e293b;margin:0 0 20px 0">
        {{ $assignment->task->title ?? 'Task Detail' }}
    </h1>

    {{-- Success Message --}}
    @if(session('success'))
    <div style="background:#dcfce7;border:1px solid #86efac;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#16a34a">
        ✓ {{ session('success') }}
    </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 300px;gap:16px">

        {{-- LEFT COLUMN --}}
        <div style="display:flex;flex-direction:column;gap:16px">

            {{-- Task Description --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 10px 0">Task Description</h3>
                <p style="font-size:13px;color:#64748b;margin:0;line-height:1.6">
                    {{ $assignment->task->description ?? 'Tidak ada deskripsi.' }}
                </p>
            </div>

            {{-- Update Progress --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0">Update Task Progress</h3>
                    <span style="font-size:12px;color:#3b82f6;font-weight:500">
                        {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                    </span>
                </div>

                {{-- Status Dropdown --}}
                <div style="margin-bottom:12px">
                    <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">Status</label>
                    <select wire:model="status"
                        style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:13px;color:#374151;background:#fff;box-sizing:border-box">
                        <option value="not_started">Not Started</option>
                        <option value="on_progress">In Progress</option>
                        <option value="waiting_revision">Waiting Revision</option>
                        <option value="revision">Revision</option>
                        <option value="done">Done</option>
                    </select>
                </div>

                {{-- Progress Slider --}}
                <div style="margin-bottom:16px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                        <label style="font-size:12px;color:#64748b;font-weight:500">Progress</label>
                        <span style="font-size:12px;font-weight:600;color:#374151">{{ $progressPercentage }}%</span>
                    </div>
                    <input type="range" wire:model.live="progressPercentage" min="0" max="100"
                        style="width:100%;accent-color:#3b82f6;cursor:pointer">
                    <div style="background:#f1f5f9;border-radius:999px;height:6px;margin-top:6px">
                        <div style="background:#3b82f6;height:6px;border-radius:999px;width:{{ $progressPercentage }}%;transition:width 0.3s"></div>
                    </div>
                </div>

                <button wire:click="updateProgress"
                    style="background:#3b82f6;color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:13px;font-weight:600;cursor:pointer">
                    Update Progress
                </button>
            </div>

            {{-- Submit Tugas --}}
            @if($assignment->status !== 'waiting_revision' && $assignment->status !== 'done' || $assignment->review_status === 'rejected')
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">Submit Tugas</h3>

                <div style="margin-bottom:12px">
                    <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">
                        Upload File Tugas
                    </label>
                    <input type="file" wire:model="submissionFile"
                        style="width:100%;border:1px dashed #cbd5e1;border-radius:8px;padding:10px;font-size:13px;color:#374151;background:#f8fafc;box-sizing:border-box">
                    @error('submissionFile')
                    <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p>
                    @enderror
                    <div wire:loading wire:target="submissionFile">
                        <p style="font-size:11px;color:#3b82f6;margin-top:4px">Mengupload file...</p>
                    </div>
                </div>

                <div style="margin-bottom:16px">
                    <label style="font-size:12px;color:#64748b;font-weight:500;display:block;margin-bottom:4px">
                        Catatan Pengumpulan
                    </label>
                    <textarea wire:model="submissionNote" rows="3"
                        placeholder="Tambahkan catatan untuk manager..."
                        style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-size:13px;color:#374151;resize:vertical;box-sizing:border-box"></textarea>
                </div>

                <button wire:click="submitTask" wire:loading.attr="disabled"
                    style="background:#16a34a;color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:13px;font-weight:600;cursor:pointer">
                    <span wire:loading.remove wire:target="submitTask">Submit Tugas</span>
                    <span wire:loading wire:target="submitTask">Mengupload...</span>
                </button>
            </div>
            @else
            <div style="background:#dcfce7;border:1px solid #86efac;border-radius:10px;padding:16px">
                <p style="font-size:13px;color:#16a34a;font-weight:600;margin:0">
                    ✓ Tugas sudah dikumpulkan — Menunggu review dari Manager
                </p>
                @if($assignment->submission_note)
                <p style="font-size:12px;color:#15803d;margin:6px 0 0 0">
                    Catatan: {{ $assignment->submission_note }}
                </p>
                @endif
            </div>
            @endif

            {{-- Comments --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">
                    Comment or Progress Notes ({{ $assignment->comments->count() }})
                </h3>

                {{-- Add Comment --}}
                <div style="display:flex;gap:10px;margin-bottom:16px;align-items:flex-start">
                    <div style="width:32px;height:32px;border-radius:50%;background:#3b82f6;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div style="flex:1">
                        <input type="text" wire:model="comment"
                            wire:keydown.enter="addComment"
                            placeholder="Add a comment or progress note..."
                            style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:13px;color:#374151;box-sizing:border-box">
                        @error('comment')
                        <p style="font-size:11px;color:#ef4444;margin-top:4px">{{ $message }}</p>
                        @enderror
                        <button wire:click="addComment"
                            style="margin-top:8px;background:#3b82f6;color:#fff;border:none;border-radius:6px;padding:6px 16px;font-size:12px;font-weight:600;cursor:pointer">
                            + Add Comment
                        </button>
                    </div>
                </div>

                {{-- Comment List --}}
                <div style="display:flex;flex-direction:column;gap:10px">
                    @forelse($assignment->comments as $c)
                    <div style="display:flex;gap:10px;align-items:flex-start">
                        <div style="width:32px;height:32px;border-radius:50%;background:#6366f1;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0">
                            {{ strtoupper(substr($c->user->name, 0, 1)) }}
                        </div>
                        <div style="flex:1;background:#f8fafc;border-radius:8px;padding:10px 12px">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
                                <span style="font-size:12px;font-weight:600;color:#374151">{{ $c->user->name }}</span>
                                <span style="font-size:11px;color:#94a3b8">{{ $c->created_at->diffForHumans() }}</span>
                            </div>
                            <p style="font-size:13px;color:#64748b;margin:0">{{ $c->comment }}</p>
                        </div>
                    </div>
                    @empty
                    <p style="font-size:12px;color:#94a3b8;text-align:center;padding:12px 0">
                        Belum ada komentar
                    </p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div style="display:flex;flex-direction:column;gap:16px">

            {{-- Task Information --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 16px 0">Task Information</h3>
                <div style="display:flex;flex-direction:column;gap:12px">

                    {{-- Assigned By --}}
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#6366f1;flex-shrink:0">
                            {{ strtoupper(substr($assignment->assignedBy->name ?? 'M', 0, 1)) }}
                        </div>
                        <div>
                            <p style="font-size:13px;font-weight:500;color:#374151;margin:0">
                                {{ $assignment->assignedBy->name ?? '-' }}
                            </p>
                            <p style="font-size:11px;color:#94a3b8;margin:0">Manager</p>
                        </div>
                    </div>

                    {{-- Due Date --}}
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <svg style="width:14px;height:14px;color:#ef4444" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:11px;color:#94a3b8;margin:0">Due date</p>
                            <p style="font-size:13px;font-weight:500;color:#374151;margin:0">
                                {{ $assignment->task->due_date ? $assignment->task->due_date->format('D, M d Y') : '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Created --}}
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <svg style="width:14px;height:14px;color:#16a34a" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:11px;color:#94a3b8;margin:0">Created</p>
                            <p style="font-size:13px;font-weight:500;color:#374151;margin:0">
                                {{ $assignment->created_at->format('n/j/Y') }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Current Status --}}
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 12px 0">Current Status</h3>

                <div style="background:#eff6ff;border-radius:8px;padding:12px;text-align:center;margin-bottom:10px">
                    <p style="font-size:13px;font-weight:600;color:#3b82f6;margin:0">
                        {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                    </p>
                    <p style="font-size:11px;color:#93c5fd;margin:4px 0 0 0">Status</p>
                </div>

                <div style="background:#f0fdf4;border-radius:8px;padding:12px;text-align:center">
                    <p style="font-size:22px;font-weight:700;color:#16a34a;margin:0">
                        {{ $assignment->progress_percentage }}%
                    </p>
                    <p style="font-size:11px;color:#86efac;margin:4px 0 0 0">Progress</p>
                </div>
            </div>

            {{-- Submission File --}}
            @if($assignment->submission_file)
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px">
                <h3 style="font-size:13px;font-weight:600;color:#374151;margin:0 0 12px 0">File Submission</h3>
                <a href="{{ asset('storage/' . $assignment->submission_file) }}" target="_blank"
                    style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#3b82f6;text-decoration:none;font-weight:500;background:#eff6ff;padding:8px 14px;border-radius:8px">
                    📎 Download File Submission
                </a>
            </div>
            @endif

        </div>
    </div>
</div>