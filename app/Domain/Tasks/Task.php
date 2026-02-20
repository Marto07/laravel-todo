<?php

namespace App\Domain\Tasks;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';
    protected $fillable = [
        'title', 
        'description', 
        'completed_at', 
        'priority',
        'position',
        'user_id',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    

}
