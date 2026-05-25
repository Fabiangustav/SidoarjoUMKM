<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\NotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function edit()
    {
        $setting = NotificationSetting::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'notif_pesanan' => true,
                'notif_produk'  => true,
                'notif_survei'  => true,
            ]
        );

        return view('seller.notification', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = NotificationSetting::firstOrCreate(
            ['user_id' => Auth::id()],
        );

        $setting->update([
            'notif_pesanan' => $request->has('notif_pesanan'),
            'notif_produk'  => $request->has('notif_produk'),
            'notif_survei'  => $request->has('notif_survei'),
        ]);

        return back()->with('success', 'Pengaturan notifikasi berhasil disimpan!');
    }
}