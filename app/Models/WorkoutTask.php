<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutTask extends Model
{
    protected $fillable = [
        'trainer_id',
        'user_id',
        'workout_id',
        'deadline',
        'status',
        'notes'
    ];

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function workout()
    {
        return $this->belongsTo(Workout::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}

