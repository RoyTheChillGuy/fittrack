<div class="row">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">
            <i class="mdi mdi-chart-line text-primary"></i>
            Users Progress
        </h3>

        
    </div>
    
    @foreach($users as $user)
        @if($user->role === 'user') 
            <div class="col-12 grid-margin stretch-card mb-4">
                <div class="card">
                    <div class="card-body">
                        <!-- USER HEADER -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">👤 {{ $user->name }}</h4>
                            <span class="badge bg-primary">
                                {{ $user->progresses->count() }} progress
                            </span>
                        </div>

                        <!-- PROGRESS LIST -->
                        @forelse($user->progresses as $progress)
                            <div class="border border-secondary rounded p-3 mb-3 bg-dark">
                                <div class="row">
                                    <div class="col-md-3 col-6">
                                        <p class="text-muted mb-1 small">Tanggal</p>
                                        <p class="fw-semibold mb-0 text-white">{{ $progress->date }}</p>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <p class="text-muted mb-1 small">Berat Badan</p>
                                        <p class="fw-semibold mb-0 text-white">{{ $progress->weight }} kg</p>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <p class="text-muted mb-1 small">Kalori Terbakar</p>
                                        <p class="fw-semibold mb-0 text-white">{{ $progress->calories_burned ?? '-' }}</p>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <p class="text-muted mb-1 small">Catatan</p>
                                        <p class="fw-semibold mb-0 text-white">{{ $progress->notes ?: '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted fst-italic">Belum ada progress.</p>
                        @endforelse

                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>
