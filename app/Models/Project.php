<?php

namespace App\Models;

use App\Traits\HasTickets;
use Illuminate\Database\Eloquent\Model;

/**
 * Project Model
 * 
 * Represents a project that can have associated support tickets.
 * Uses the HasTickets trait for polymorphic ticket relationships.
 * 
 * @package App\Models
 */
class Project extends Model
{
    use HasTickets;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
    ];
}
