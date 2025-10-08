<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'id_user',
        'action',
        'ip',
        'user_agent',
        'message',
    ];

    public function user()
    {
        // pastikan model User kamu menunjuk ke tabel tb_user
        return $this->belongsTo(User::class, 'id_user');
    }
}
