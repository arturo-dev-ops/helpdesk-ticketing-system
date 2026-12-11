<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'body' => 'required|string|max:5000',
            'is_internal' => 'boolean',
        ]);

        // Verificar autorización
        $this->authorize('update', $ticket);

        $isInternal = $request->boolean('is_internal') && Auth::user()->isAgent();

        $comment = Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'body' => $request->body,
            'is_internal' => $isInternal,
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Comentario añadido correctamente.');
    }
}