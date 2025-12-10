<div class="content-wrapper">
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <!-- HEADER -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                        <h3 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            {{-- <i class="mdi mdi-chart-line text-primary"></i> --}}
                            Progress Tracking
                        </h3>

                        <button class="btn btn-primary mt-2 mt-md-0" wire:click="openModal">
                            <i class="mdi mdi-plus"></i> Add Progress
                        </button>
                    </div>

                    <!-- TABLE -->
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-0">

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered mb-0 align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Date</th>
                                            <th>Weight (kg)</th>
                                            <th>Calories Burned</th>
                                            <th>Notes</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($progresses as $p)
                                            <tr>
                                                <td>{{ $p->date }}</td>
                                                <td>{{ $p->weight }}</td>
                                                <td>{{ $p->calories_burned ?? '-' }}</td>
                                                <td>{{ $p->note }}</td>

                                                <td class="text-center">
                                                    <button wire:click="openModal({{ $p->id }})"
                                                        class="btn btn-sm btn-warning me-1">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </button>

                                                    <button wire:click="delete({{ $p->id }})" class="btn btn-sm btn-danger">
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">
                                                    No progress recorded yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    <!-- MODAL -->
                    <div wire:ignore.self class="modal fade" id="progressModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">

                                <form wire:submit.prevent="save">

                                    <!-- HEADER -->
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="mdi mdi-chart-line"></i>
                                            {{ $editingId ? 'Edit Progress' : 'Add Progress' }}
                                        </h5>

                                        {{-- <button type="button" class="btn-close btn-close-white"
                                            wire:click="closeModal"></button> --}}
                                    </div>

                                    <!-- BODY -->
                                    <div class="modal-body">

                                        <div class="row g-3">

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Date</label>
                                                <input type="date" class="form-control" wire:model="date">
                                                @error('date') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Weight (kg)</label>
                                                <input type="number" class="form-control" wire:model="weight"
                                                    placeholder="70">
                                                @error('weight') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label fw-bold">Calories Burned</label>
                                                <input type="number" class="form-control" wire:model="calories_burned"
                                                    placeholder="Enter calories">
                                                @error('calories_burned') <small
                                                    class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label fw-bold">Notes</label>
                                                <textarea class="form-control" rows="3" wire:model="notes"
                                                    placeholder="Jogging, gym session, etc"></textarea>
                                                @error('notes') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                        </div>

                                    </div>

                                    <!-- FOOTER -->
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light"
                                            wire:click="closeModal">Cancel</button>

                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="mdi mdi-content-save"></i>
                                            {{ $editingId ? 'Update' : 'Save' }}
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            window.addEventListener('openModal', () => {
                new bootstrap.Modal(document.getElementById('progressModal')).show();
            });

            window.addEventListener('closeModal', () => {
                let modal = bootstrap.Modal.getInstance(document.getElementById('progressModal'));
                if (modal) modal.hide();
            });
        </script>
    @endpush

</div>