<div class="content-wrapper">

    {{-- <div class="page-header">
        <h3 class="page-title">Workout Schedule</h3>
    </div> --}}

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h4 class="card-title mb-0">Workout List</h4>

                        <button class="btn btn-primary btn-sm mt-2 mt-md-0" data-bs-toggle="modal"
                            data-bs-target="#workoutModal" wire:click="openModal">
                            <i class="mdi mdi-plus"></i> Add Workout
                        </button>
                    </div>


                    @if ($workouts->count() == 0)
                        <div class="text-center p-5 text-muted">
                            <i class="mdi mdi-weight-lifter fs-1"></i>
                            <p>No workouts found.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Workout Name</th>
                                        <th>Category</th>
                                        <th>Duration</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($workouts as $index => $w)
                                        <tr wire:key="workout-{{ $w->id }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $w->name }}</td>
                                            <td>{{ $w->category }}</td>
                                            <td>{{ $w->duration }} min</td>
                                            <td>{{ $w->description }}</td>

                                            <td class="d-flex gap-1">
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#workoutModal" wire:click="openModal({{ $w->id }})">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>

                                                <button class="btn btn-danger btn-sm" wire:click="confirmDelete({{ $w->id }})">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    @endif

                </div>
            </div>


            <!-- Modal -->
            <div wire:ignore.self class="modal fade" id="workoutModal" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <form wire:submit.prevent="save">

                            {{-- HEADER --}}
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title d-flex align-items-center gap-2">
                                    <i class="mdi mdi-dumbbell"></i>
                                    {{ $editingId ? 'Edit Workout' : 'Add Workout' }}
                                </h5>
                                {{-- <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button> --}}
                            </div>

                            {{-- BODY --}}
                            <div class="modal-body">

                                <div class="row">

                                    {{-- Name --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Workout Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-primary text-white">
                                                <i class="mdi mdi-weight-lifter"></i>
                                            </span>

                                            <select class="form-select" wire:model="name">
                                                <option value="">-- Select Workout --</option>
                                                <option value="Push-Up">Push-Up</option>
                                                <option value="Pull-Up">Pull-Up</option>
                                                <option value="Sit-Up">Sit-Up</option>
                                                <option value="Plank">Plank</option>
                                                <option value="Jogging">Jogging</option>
                                                <option value="Running">Running</option>
                                                <option value="Squat">Squat</option>
                                                <option value="Lunges">Lunges</option>
                                                <option value="Burpees">Burpees</option>
                                                <option value="Jumping Jacks">Jumping Jacks</option>
                                            </select>

                                        </div>
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>


                                    {{-- Category --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Category</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-info text-white">
                                                <i class="mdi mdi-tag-multiple"></i>
                                            </span>

                                            <select class="form-select" wire:model="category">
                                                <option value="">-- Select Category --</option>
                                                <option value="Cardio">Cardio</option>
                                                <option value="Strength">Strength</option>
                                                <option value="Flexibility">Flexibility</option>
                                                <option value="Endurance">Endurance</option>
                                                <option value="HIIT">HIIT</option>
                                                <option value="Balance">Balance</option>
                                            </select>

                                        </div>
                                        @error('category') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>


                                    {{-- Duration --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Duration (min)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-warning text-dark">
                                                    <i class="mdi mdi-timer"></i>
                                                </span>
                                            </div>
                                            <input type="number" class="form-control" wire:model="duration"
                                                placeholder="30, 45, 60">
                                        </div>
                                        @error('duration') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-bold">Description</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-secondary text-white">
                                                    <i class="mdi mdi-text"></i>
                                                </span>
                                            </div>
                                            <textarea rows="4" class="form-control" wire:model="description"
                                                placeholder="Workout details, notes..."></textarea>
                                        </div>
                                        @error('description') <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                            {{-- FOOTER --}}
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="mdi mdi-check-circle"></i>
                                    {{ $editingId ? 'Save Changes' : 'Add Workout' }}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('close-modal', () => {
            bootstrap.Modal.getInstance(document.getElementById('workoutModal')).hide();
        });

        // Delete confirmation
        window.addEventListener('confirm-delete', event => {
            if (confirm("Are you sure you want to delete this workout?")) {
                Livewire.dispatch('deleteConfirmed', { id: event.detail.id });
            }
        });
    </script>

</div>