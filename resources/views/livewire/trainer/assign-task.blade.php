<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">
            <i class="mdi mdi-clipboard-check text-primary"></i>
            Assign Workout
        </h3>

        
    </div>
    <div class="card">
        <div class="card-body">

            <h4 class="card-title">Beri Tugas Workout ke User</h4>

            @if (session()->has('success'))
                <div class="alert alert-success mt-2">{{ session('success') }}</div>
            @endif

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>User</label>
                    <select wire:model="selectedUser" class="form-select">
                        <option value="">-- Pilih User --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>

                </div>

                <div class="col-md-6 mb-3">
                    <label>Workout</label>
                    <select wire:model="selectedWorkout" class="form-select">
                        <option value="">-- Select Workout --</option>
                        @foreach($workouts as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>

                </div>

                <div class="col-md-6 mb-3">
                    <label>Deadline</label>
                    <input type="date" wire:model="deadline" class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Catatan</label>
                    <textarea wire:model="notes" class="form-control" rows="3"></textarea>
                </div>

            </div>

            <button wire:click="assign" class="btn btn-primary mt-3">
                Berikan Tugas
            </button>
        </div>
    </div>
</div>