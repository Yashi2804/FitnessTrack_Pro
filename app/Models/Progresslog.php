<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Progresslog extends Model
{
      use HasFactory;
      protected $table = 'progress_logs';
       protected $fillable = [
        'user_id',
        'workout_id',
        'date',
        'status',
        'notes'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
}
