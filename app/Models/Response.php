<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'body',
        'is_ai_generated'
    ];

    protected $casts = [
        'is_ai_generated' => 'boolean',
    ];

    // Relaciones
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
