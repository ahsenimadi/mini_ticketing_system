<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Database\QueryException;

class TicketController extends Controller
{
    public function index()
    {
        try {
            $tickets = auth()->user()->tickets()->with('replies')->get();
            return response()->json([
                'status' => true,
                'tickets' => $tickets
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch tickets',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'title' => 'required',
                'description' => 'required'
            ]);

            $ticket = Ticket::create([
                'user_id' => auth()->id(),
                'title' => $data['title'],
                'description' => $data['description'],
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Ticket created',
                'ticket' => $ticket
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Database error occurred',
                'error' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Ticket $ticket)
    {
        try {
            $this->authorizeTicket($ticket);

            $data = $request->validate([
                'title' => 'required',
                'description' => 'required'
            ]);

            $ticket->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Ticket updated'
            ]);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update ticket',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function close(Ticket $ticket)
    {
        try {
            $this->authorizeTicket($ticket);

            $ticket->update(['status' => 'closed']);

            return response()->json([
                'status' => true,
                'message' => 'Ticket closed'
            ]);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to close ticket',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function authorizeTicket($ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Unauthorized');
        }
    }
}
