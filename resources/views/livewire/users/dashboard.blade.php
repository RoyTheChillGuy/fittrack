<div>
    <div class="row">
        <!-- Grafik Progress Mingguan (Full Width) -->
        <div class="col-12 grid-margin stretch-card mb-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Progress Mingguan</h4>
                    <p class="card-description">
                        Kalori Terbakar per Hari
                    </p>
                    <canvas id="weeklyProgressChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel Jadwal Workout Hari Ini (Full Width) -->
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Jadwal Workout Hari Ini</h4>
                    <p class="card-description">
                        {{ now()->format('l, d F Y') }}
                    </p>

                    <div class="table-responsive">
                        <table class="table text-white">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Jenis Latihan</th>
                                    <th>Durasi</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todayWorkouts ?? [] as $workout)
                                    <tr>
                                        <td>{{ $workout->time ?? '-' }}</td>
                                        <td>{{ $workout->workout->name ?? '-' }}</td>
                                        <td>{{ $workout->workout->duration ?? 0 }} menit</td>
                                        <td>
                                            @if ($workout->status === 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif ($workout->status === 'in_progress')
                                                <span class="badge bg-info">In Progress</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            Tidak ada jadwal workout hari ini
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- <!-- Auto-refresh setiap 30 detik -->
    @script
    <script>
        setInterval(() => {
            $wire.refresh();
        }, 30000);
    </script>
    @endscript --}}

    @push('scripts')
        <script>
            document.addEventListener("livewire:navigated", () => {
                renderChart();
            });

            document.addEventListener("DOMContentLoaded", () => {
                renderChart();
            });

            function renderChart() {
                const ctx = document.getElementById('weeklyProgressChart');
                if (!ctx) return;

                const chartData = @json($chartData);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: Object.keys(chartData),
                        datasets: [{
                            label: 'Kalori Terbakar',
                            data: Object.values(chartData),

                            // warna garis & titik transparan
                            borderColor: 'rgba(255, 255, 255, 0.6)',
                            backgroundColor: 'rgba(255, 255, 255, 0.3)',

                            borderWidth: 3,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            tension: 0.3
                        }]
                    }
                });
            }
        </script>



    @endpush
</div>