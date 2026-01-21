<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        // sementara kosong / contoh dummy
        $notifications = [];
        return view('notifications', compact('notifications'));
    }
}
