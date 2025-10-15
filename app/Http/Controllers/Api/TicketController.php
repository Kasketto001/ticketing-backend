<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Ticket::with('user')->orderBy('created_at', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $r)
    {
        $d = $r->validate(['title' => 'required|string|max:255', 'description' => 'nullable|string']);
        $ticket = $r->user()->tickets()->create($d);
        return response()->json($ticket, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        $user = auth()->user();

        // Se non sei admin e il ticket non è tuo → 403
        if ($user->role !== 'admin' && $ticket->user_id !== $user->id) {
            return response()->json(['message' => 'Non autorizzato.'], 403);
        }

        return response()->json($ticket->load('user'), 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $r, Ticket $ticket)
    {
        if ($r->user()->id !== $ticket->user_id && $r->user()->role !== 'admin') {
            return response()->json(['message' => 'Accesso negato. Non puoi aggiornare questo ticket.'], 403);
        }
        $d = $r->validate(['title' => 'sometimes|required|string|max:255', 'description' => 'sometimes|nullable|string', 'status' => 'sometimes|required|in:open,in_progress,closed']);
        $ticket->update($d);
        return response()->json($ticket);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $r, Ticket $ticket)
    {
        if ($r->user()->id !== $ticket->user_id && $r->user())
            ;
    }
}
