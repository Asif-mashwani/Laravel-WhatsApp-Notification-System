<?php

namespace App\Http\Controllers;

use App\Models\WhatsappLog;

class WhatsappLogController extends Controller
{
    public function index()
    {
        $logs = WhatsappLog::with('order')
            ->latest()
            ->get();

        return view('whatsapp.logs', compact('logs'));
    }
}