<?php

namespace App\Models;

use App\Traits\HasTickets;
use Illuminate\Database\Eloquent\Model;

/**
 * Donation Model
 * 
 * Represents a donation that can have associated support tickets.
 * Uses the HasTickets trait for polymorphic ticket relationships.
 * 
 * @package App\Models
 */
class Donation extends Model
{
    use HasTickets;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'amount',
        'donor_name',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
    ];
}
