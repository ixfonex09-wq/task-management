<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'assigned_to',
        'created_by'
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    // Relationship to the user this task is assigned to
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Relationship to the user who created this task
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}