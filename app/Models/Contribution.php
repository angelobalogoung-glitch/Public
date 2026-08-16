<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'collection_date',
        'notes',
    ];

    /**
     * Relation : Une contribution appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}