<div style="padding:24px;font-family:inherit">
    @if($this->assignment)
        @livewire('task-detail', ['assignment' => $this->assignment], key($this->assignment->id))
    @else
        <p style="color:#94a3b8;text-align:center;padding:40px">Assignment tidak ditemukan.</p>
    @endif
</div>