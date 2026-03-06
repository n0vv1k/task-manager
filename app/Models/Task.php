<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Board;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'board_id',
        'title',
        'description',
        'status',
        'position',
        'due_at'
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }
}

