<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Ticket::class, 'ticket');
    }

    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'assignee'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%")
                ->orWhere('description', 'like', "%{$request->search}%"));

        // Los usuarios solo ven sus propios tickets, admins/agentes ven todos
        if (!Auth::user()->hasRole('admin') && !Auth::user()->hasRole('agent')) {
            $query->where('user_id', Auth::id());
        }

        $tickets = $query->latest()->paginate(15)->withQueryString();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'category' => 'nullable|string|max:100',
            'source' => 'nullable|string|max:50',
        ]);

        $ticket = Ticket::create(array_merge($validated, [
            'user_id' => Auth::id(),
            'status' => 'open',
            'source' => $validated['source'] ?? 'web',
        ]));

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket creado correctamente.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'assignee', 'comments.user']);
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => ['required', Rule::in(['open', 'in_progress', 'pending', 'closed'])],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'category' => 'nullable|string|max:100',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $oldStatus = $ticket->status;
        $ticket->update($validated);

        // Actualizar timestamps de estado
        if ($oldStatus !== 'closed' && $ticket->status === 'closed') {
            $ticket->update(['closed_at' => now()]);
        } elseif ($oldStatus !== 'in_progress' && $ticket->status === 'in_progress') {
            // Se está trabajando en el ticket
        } elseif ($oldStatus !== 'resolved' && in_array($ticket->status, ['closed', 'resolved'])) {
            $ticket->update(['resolved_at' => now()]);
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket actualizado correctamente.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')
            ->with('success', 'Ticket eliminado correctamente.');
    }
}