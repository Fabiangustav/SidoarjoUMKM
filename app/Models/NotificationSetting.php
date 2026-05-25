<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = [
        'user_id',
        'notif_pesanan',
        'notif_produk',
        'notif_survei',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}