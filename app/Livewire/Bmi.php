<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Bmi extends Component
{
    protected $layout = 'components.layouts.app';
    public $height, $weight, $bmi, $category;

    public function calculate()
    {
        $this->validate([
            'height' => 'required|numeric|min:50|max:300',
            'weight' => 'required|numeric|min:20|max:500',
        ]);

        $heightInMeters = $this->height / 100;
        $this->bmi = round($this->weight / ($heightInMeters * $heightInMeters), 2);

        if ($this->bmi < 18.5) {
            $this->category = 'Underweight';
        } elseif ($this->bmi < 25) {
            $this->category = 'Normal weight';
        } elseif ($this->bmi < 30) {
            $this->category = 'Overweight';
        } else {
            $this->category = 'Obese';
        }
    }

    public function resetCalculator()
    {
        $this->height = '';
        $this->weight = '';
        $this->bmi = null;
        $this->category = '';
    }

    public function render()
    {
        return view('livewire.users.bmi');
    }
}
