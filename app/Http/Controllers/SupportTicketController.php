<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    // Список тикетов (для пользователя - свои, для поддержки - все)
    public function index()
    {
        if (in_array(Auth::user()->role, ['admin', 'support'])) {
            $tickets = SupportTicket::with('user')->latest()->get();
        } else {
            $tickets = Auth::user()->supportTickets()->latest()->get();
        }
        return view('tickets.index', compact('tickets'));
    }

    // Форма создания (для пользователя)
    public function create()
    {
        return view('tickets.create');
    }

    // Сохранение вопроса
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'question' => 'required|string',
        ]);

        $request->user()->supportTickets()->create($validated);

        return redirect()->route('tickets.index')->with('success', 'Вопрос отправлен в техподдержку!');
    }

    // Форма ответа (для поддержки)
    public function edit(SupportTicket $ticket)
    {
        if (!in_array(Auth::user()->role, ['admin', 'support'])) abort(403);
        return view('tickets.edit', compact('ticket'));
    }

    // Сохранение ответа
    public function update(Request $request, SupportTicket $ticket)
    {
        if (!in_array(Auth::user()->role, ['admin', 'support'])) abort(403);

        $validated = $request->validate([
            'answer' => 'required|string',
            'status' => 'required|string|in:open,in_progress,closed',
        ]);

        $ticket->update([
            'answer' => $validated['answer'],
            'status' => $validated['status'],
            'support_id' => Auth::id(),
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ответ сохранен!');
    }
}