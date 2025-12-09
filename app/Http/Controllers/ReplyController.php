<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Reply;
use Illuminate\Database\QueryException;

class ReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        try {
            // Validation
            $data = $request->validate([
                'message' => 'required'
            ]);

            // Create reply
            $reply = Reply::create([
                'ticket_id' => $ticket->id,
                'user_id' => auth()->id(),
                'message' => $data['message']
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Reply added',
                'reply' => $reply
            ]);

        } catch (QueryException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Database error occurred while adding reply',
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
}
