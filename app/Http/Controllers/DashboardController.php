<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\WhatsappLog;

class DashboardController extends Controller
{
    public function index()
    {
        $customers = Customer::count();
        $orders = Order::count();
        $notifications = WhatsappLog::count();

        return view('dashboard.index', compact(
            'customers',
            'orders',
            'notifications'
        ));
    }
}