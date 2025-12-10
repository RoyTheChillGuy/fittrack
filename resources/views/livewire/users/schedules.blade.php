<div class="content-wrapper">
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h4 class="card-title mb-0">Schedule List</h4>

                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal"
                            wire:click="openModal">
                            <i class="mdi mdi-plus"></i> Add Schedule
                        </button>

                    </div>



                    @if ($schedules->count() == 0)
                        <div class="text-center p-5 text-muted">
                            <i class="mdi mdi-calendar fs-1"></i>
                            <p>No schedules found.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Workout</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($schedules as $index => $s)
                                        <tr wire:key="schedule-{{ $s->id }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $s->date }}</td>
                                            <td>{{ $s->time }}</td>
                                            <td>{{ $s->workout->name }}</td>
                                            <td>
                                                @if($s->status === 'completed')
                                                    <label class="badge badge-success">Completed</label>
                                                @elseif($s->status === 'in_progress')
                                                    <label class="badge badge-info">In Progress</label>
                                                @else
                                                    <label class="badge badge-warning">Pending</label>
                                                @endif
                                            </td>

                                            <td class="d-flex gap-1">
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#scheduleModal" wire:click="openModal({{ $s->id }})">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>

                                                <button class="btn btn-danger btn-sm" wire:click="delete({{ $s->id }})">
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
        </div>
    </div>


    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="scheduleModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="save">

                    {{-- HEADER --}}
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title d-flex align-items-center gap-2">
                            <i class="mdi mdi-calendar"></i>
                            {{ $editingId ? 'Edit Schedule' : 'Add Schedule' }}
                        </h5>
                        {{-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button> --}}
                    </div>

                    {{-- BODY --}}
                    <div class="modal-body">

                        <div class="row">

                            {{-- WORKOUT --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Workout</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="mdi mdi-weight-lifter"></i>
                                    </span>

                                    <select class="form-select" wire:model="workout_id">
                                        <option value="">-- Select Workout --</option>
                                        @foreach ($workouts as $w)
                                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                                        @endforeach
                                    </select>

                                </div>
                                @error('workout_id') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>


                            {{-- DATE --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Date</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-info text-white">
                                            <i class="mdi mdi-calendar"></i>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control" wire:model="date">
                                </div>
                                @error('date') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>


                            {{-- TIME --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Time</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-warning text-dark">
                                            <i class="mdi mdi-clock"></i>
                                        </span>
                                    </div>
                                    <input type="time" class="form-control" wire:model="time">
                                </div>
                                @error('time') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            {{-- STATUS --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-secondary text-white">
                                        <i class="mdi mdi-tag"></i>
                                    </span>

                                    <select class="form-select" wire:model="status">
                                        <option value="pending">Pending</option>
                                        <option value="in_progress">In Progress</option>
                                        <option value="completed">Completed</option>
                                    </select>

                                </div>
                                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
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
                            {{ $editingId ? 'Save Changes' : 'Add Schedule' }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>

        window.addEventListener('close-modal', () => {
            bootstrap.Modal.getInstance(document.getElementById('scheduleModal')).hide();
        });

        // Delete confirmation
        window.addEventListener('confirm-delete', event => {
            if (confirm("Are you sure you want to delete this schedule?")) {
                Livewire.dispatch('deleteConfirmed', { id: event.detail.id });
            }
        });
    </script>

</div>