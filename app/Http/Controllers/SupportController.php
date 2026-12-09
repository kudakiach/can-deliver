<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function index()
    {
        return view('support.index');
    }

    public function create()
    {
        return view('support.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'category' => [
                'required',
                'in:account,buying,selling,promotions,referrals,safety,other',
            ],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:10000'],
        ]);

        $user = $request->user();

        $ticket = DB::transaction(function () use ($validated, $user) {
            $ticket = SupportTicket::create([
                'user_id' => $user?->id,
                'ticket_number' => 'CD-' . now()->format('ymd') . '-' .
                    Str::upper(Str::random(6)),
                'name' => $user?->name ?? $validated['name'],
                'email' => $user?->email ?? $validated['email'],
                'category' => $validated['category'],
                'subject' => $validated['subject'],
                'status' => 'open',
                'priority' => 'normal',
                'last_reply_at' => now(),
            ]);

            $ticket->messages()->create([
                'user_id' => $user?->id,
                'sender_type' => $user ? 'customer' : 'guest',
                'sender_name' => $user?->name ?? $validated['name'],
                'sender_email' => $user?->email ?? $validated['email'],
                'message' => $validated['message'],
            ]);

            return $ticket;
        });

        // Email notifications will be added in the next implementation stage.

        return redirect()
            ->route('support.create')
            ->with('success', 'Your support request has been submitted successfully. Your ticket number is ' . $ticket->ticket_number . '.');
    }

    public function tickets(Request $request)
    {
        $tickets = SupportTicket::where('user_id', $request->user()->id)
            ->with('latestMessage')
            ->latest()
            ->paginate(10);

        return view('support.tickets.index', compact('tickets'));
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $ticket->load(['messages' => function ($query) {
            $query->where('is_internal', false)->oldest();
        }]);

        return view('support.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        if (in_array($ticket->status, ['resolved', 'closed'], true)) {
            return back()->with('error', 'This ticket is closed. Please submit a new support request if you still need help.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:10000'],
        ]);

        $user = $request->user();

        $ticket->messages()->create([
            'user_id' => $user->id,
            'sender_type' => 'customer',
            'sender_name' => $user->name,
            'sender_email' => $user->email,
            'message' => $validated['message'],
        ]);

        $ticket->update([
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        return back()->with('success', 'Your reply has been sent.');
    }
}
