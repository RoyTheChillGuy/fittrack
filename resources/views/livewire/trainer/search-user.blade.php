<div>

    {{-- SEARCH BAR - selalu tampil --}}
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Cari user..." wire:model.live="keyword">

        <span class="input-group-text">
            <i class="mdi mdi-magnify"></i>
        </span>
    </div>


    @if(!$selectedUser && $keyword)
        <div class="card mt-2" style="max-height: 400px; overflow-y: auto;">
            <ul class="list-group list-group-flush">
                @forelse ($users as $user)
                    <li class="list-group-item bg-dark d-flex justify-content-between align-items-center">
                        <span>
                            <span class="text-white">👤 {{ $user->name }}</span><br>
                            <small class="text-muted">{{ $user->email }}</small>
                        </span>

                        <button class="btn btn-primary btn-sm" wire:click="openUser({{ $user->id }})">
                            Lihat
                        </button>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Tidak ada user ditemukan.</li>
                @endforelse
            </ul>
        </div>
    @endif


    {{-- MODAL DETAIL USER --}}
    @if($showModal && $selectedUser)
        <div class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5);" tabindex="-1" wire:click="back">
            <div class="modal-dialog modal-lg" style="margin-top: 100px;" wire:click.stop>
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail User</h5>
                        <button type="button" class="btn-close" wire:click="back" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
 {{-- LIST USER (hanya muncul kalau belum pilih user) --}}
   
                        {{-- USER DATA --}}
                        <h5>👤 Informasi User</h5>
                        <div class="p-3 bg-dark rounded mb-3">
                            <p class="mb-2"><b class="text-white">Nama:</b> <span
                                    class="text-white">{{ $selectedUser->name }}</span></p>
                            <p class="mb-2"><b class="text-white">Email:</b> <span
                                    class="text-white">{{ $selectedUser->email }}</span></p>
                            <p class="mb-0"><b class="text-white">Dibuat:</b> <span
                                    class="text-white">{{ $selectedUser->created_at->format('d M Y') }}</span></p>
                        </div>

                        <hr>

                        {{-- WORKOUT --}}
                        <h5>🏋️ Assigned Workout</h5>
                        @if($selectedUser->assignedTasks->count())
                            <ul class="list-group mb-3">
                                @foreach($selectedUser->assignedTasks as $task)
                                    <li class="list-group-item bg-dark">
                                        <b class="text-white">{{ $task->workout->name }}</b><br>
                                        <small class="text-muted">{{ $task->workout->description ?? 'Tanpa deskripsi' }}</small>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Belum ada workout diberikan.</p>
                        @endif

                        <hr>

                        {{-- PROGRESS --}}
                        <h5>📈 Progress User</h5>
                        @if($selectedUser->progresses->count())
                            <ul class="list-group mb-3">
                                @foreach($selectedUser->progresses as $prog)
                                    <li class="list-group-item bg-dark d-flex justify-content-between align-items-center">
                                        <span>
                                            <b class="text-white">{{ $prog->date }}</b><br>
                                            <small class="text-muted">Status: {{ $prog->status }}</small>
                                        </span>
                                        <span class="badge bg-success">
                                            {{ ucfirst($prog->progress_type ?? 'done') }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Belum ada progress.</p>
                        @endif

                        <hr>

                        {{-- STATISTIK --}}
                        <h5>📊 Statistik</h5>
                        <div class="p-3 bg-dark rounded">
                            <ul class="mb-0">
                                <li class="text-white">Total Workout: <b>{{ $selectedUser->assignedTasks->count() }}</b>
                                </li>
                                <li class="text-white">Total Progress Input: <b>{{ $selectedUser->progresses->count() }}</b>
                                </li>
                            </ul>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="back">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>