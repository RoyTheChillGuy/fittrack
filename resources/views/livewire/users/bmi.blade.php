<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">BMI Calculator</h3>
    </div>

    <div class="row">
        <div class="col-lg-6 grid-margin stretch-card bmi-hover">
            <div class="card ">
                <div class="card-body">
                    <h4 class="card-title">Calculate Your BMI</h4>
                    <form wire:submit="calculate">
                        <div class="form-group">
                            <label>Height (cm)</label>
                            <input type="number" class="form-control" wire:model="height"
                                placeholder="Enter height in cm" required>
                            @error('height') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Weight (kg)</label>
                            <input type="number" step="0.1" class="form-control" wire:model="weight"
                                placeholder="Enter weight in kg" required>
                            @error('weight') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Calculate BMI</button>
                        <button type="button" class="btn btn-secondary" wire:click="resetCalculator">Reset</button>
                    </form>
                </div>
            </div>
        </div>

        @if($bmi)
            <div class="col-lg-6 grid-margin stretch-card bmi-hover">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Your BMI Result</h4>

                        @php
                            $colorClass = match ($category) {
                                'Normal weight' => 'bg-success',
                                'Underweight', 'Overweight' => 'bg-warning text-dark',
                                'Obese' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                        @endphp

                        {{-- SINGLE CARD --}}
                        <div class="card {{ $colorClass }} text-white mb-3">

                            <div class="card-body text-center">

                                <h1 class="fw-bold">{{ $bmi }}</h1>
                                <h3 class="fw-bold">{{ $category }}</h3>
                                <p class="mb-2">BMI Value</p>

                                

                            </div>
                        </div>

                        {{-- BMI CATEGORY LIST --}}
                        <div class="mt-4">
                            <h5>BMI Categories:</h5>
                            <ul class="list-group">
                                <li class="list-group-item bg-dark text-light">Underweight: &lt; 18.5</li>
                                <li class="list-group-item bg-dark text-light">Normal weight: 18.5 - 24.9</li>
                                <li class="list-group-item bg-dark text-light">Overweight: 25 - 29.9</li>
                                <li class="list-group-item bg-dark text-light">Obese: ≥ 30</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        @endif


    </div>
    <style>
    .bmi-hover:hover {
        transform: translateY(-6px);
        transition: 0.25s ease-in-out;
        box-shadow: 0 0 25px rgba(0,0,0,0.25);
        cursor: pointer;
    }
</style>

</div>

