<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    protected $fillable = [
        'subject',
        'body',
        'status',
        'user_id',        // remitente
        'recipient_id',   // destinatario
    ];

    // Remitente del email
    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Destinatario del email
    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }
}
