<div>
    <h3 class="card-title mb-3">
         <i class="mdi mdi-account-multiple-check text-primary   "></i>
        Task Monitoring</h3>

    @foreach($users as $user)

        <div class="card mb-3">
            <div class="card-body">

                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>

                <hr>

                <h6 class="text-primary">Tugas Workout</h6>
                @forelse($user->assignedTasks as $task)
                    <div class="p-2 bg-dark rounded mb-2">
                        <b class="text-white">{{ $task->workout->name }}</b><br>
                        <span class="text-muted">Deadline: {{ $task->deadline ?? '-' }}</span><br>
                        <span class="text-muted">Status:</span>
                        <span class="badge bg-{{ $task->status == 'done' ? 'success' : 'warning' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted">Tidak ada tugas.</p>
                @endforelse

            </div>
        </div>
    @endforeach
</div>
