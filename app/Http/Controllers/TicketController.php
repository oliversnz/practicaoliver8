<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = \App\Models\Ticket::orderBy('created_at', 'desc')->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show purchase history for the currently logged-in user.
     */
    public function myHistory()
    {
        $userName = Auth::user()->name;
        $tickets  = \App\Models\Ticket::where('cliente', $userName)
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        return view('purchases.history', compact('tickets'));
    }
}
