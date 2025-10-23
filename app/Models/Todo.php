<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToDo extends Model
{
    use HasFactory;

    protected $table = 'todos';

    protected $fillable = ['title', 'description', 'is_done', 'completed_at'];

    // Gunakan casts untuk waktu
    protected $casts = [
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Format tampilan waktu otomatis
    public function getCompletedAtFormattedAttribute()
    {
        return $this->completed_at ? $this->completed_at->format('d-m-Y H:i:s') : '-';
    }

    public function getUpdatedAtFormattedAttribute()
    {
        return $this->updated_at ? $this->updated_at->format('d-m-Y H:i:s') : '-';
    }
}
