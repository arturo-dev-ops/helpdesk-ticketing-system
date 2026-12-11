<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * Determine whether the user can view any tickets.
     */
    public function viewAny(User $user): bool
    {
        return true; // Los usuarios autenticados ven sus tickets (filtrado en controlador)
    }

    /**
     * Determine whether the user can view the ticket.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        // Admin y agentes ven todo
        if ($user->isAgent() || $user->isAdmin()) {
            return true;
        }
        // El creador del ticket
        if ($ticket->user_id === $user->id) {
            return true;
        }
        // El asignado al ticket
        if ($ticket->assigned_to === $user->id) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can create tickets.
     */
    public function create(User $user): bool
    {
        return true; // Cualquier usuario autenticado puede crear tickets
    }

    /**
     * Determine whether the user can update the ticket.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        // Admin y agentes pueden actualizar cualquier ticket
        if ($user->isAgent() || $user->isAdmin()) {
            return true;
        }
        // El creador puede actualizar su ticket (si no está cerrado)
        if ($ticket->user_id === $user->id && !$ticket->isClosed()) {
            return true;
        }
        // El asignado puede actualizar
        if ($ticket->assigned_to === $user->id) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can delete the ticket.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        // Solo admin puede eliminar
        if ($user->isAdmin()) {
            return true;
        }
        // El creador puede eliminar solo si está abierto
        if ($ticket->user_id === $user->id && $ticket->status === 'open') {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can restore the ticket.
     */
    public function restore(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the ticket.
     */
    public function forceDelete(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }
}