<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketAdminController extends Controller
{
    public function index()
    {
        return response()->json(
            Ticket::with('user', 'replies')->get()
        );
    }

    public function changeStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,closed'
        ]);

        $ticket->update(['status' => $request->status]);

        return response()->json(['message' => 'Status updated']);
    }
}


