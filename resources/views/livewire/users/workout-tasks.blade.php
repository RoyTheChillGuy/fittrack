<div class="row">
    @forelse($tasks as $task)
        <div class="col-12 col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-2">{{ $task->workout->name }}</h5>

                    <p class="mb-1">
                        <strong>Deadline:</strong>
                        {{ $task->deadline ?? 'Tidak ada' }}
                    </p>

                    <p class="mb-2">
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $task->status == 'done' ? 'success' : 'warning' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </p>

                    @if ($task->notes)
                        <p class="text-muted">{{ $task->notes }}</p>
                    @endif

                    @if ($task->status == 'pending')
                        <button class="btn btn-success btn-sm mt-2" wire:click="markDone({{ $task->id }})">
                            Tandai Selesai
                        </button>
                    @endif

                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada tugas workout.</p>
    @endforelse
</div>
