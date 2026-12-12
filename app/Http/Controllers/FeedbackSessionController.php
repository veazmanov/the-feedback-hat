<?php

namespace App\Http\Controllers;

use App\Models\FeedbackSession;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeedbackSessionController extends Controller
{
    public function store(): RedirectResponse
    {
        return redirect()->route('sessions.show', FeedbackSession::start());
    }

    public function show(FeedbackSession $session): View
    {
        $draw = $session->draw();
        $pairs = collect($draw['pairs']);

        $people = $session->participants->map(fn (Participant $p) => [
            'person' => $p,
            'from' => $pairs->where('to.id', $p->id)->pluck('from')->sortBy('name')->values(),
            'to' => $pairs->where('from.id', $p->id)->pluck('to')->sortBy('name')->values(),
        ]);

        return view('sessions.show', [
            'session' => $session,
            'people' => $people,
            'perPerson' => $draw['perPerson'],
        ]);
    }

    public function addPerson(Request $request, FeedbackSession $session): RedirectResponse
    {
        $email = strtolower(trim((string) $request->input('email')));
        $request->merge(['email' => $email === '' ? null : $email]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'nullable', 'email', 'max:255',
                Rule::unique('participants')->where('feedback_session_id', $session->id),
            ],
        ], [
            'email.unique' => 'Someone with that email is already in this session.',
        ]);

        $session->participants()->create($data);

        return redirect()->route('sessions.show', $session);
    }

    public function removePerson(FeedbackSession $session, Participant $participant): RedirectResponse
    {
        abort_unless($participant->feedback_session_id === $session->id, 404);
        $participant->delete();

        return redirect()->route('sessions.show', $session);
    }

    public function shuffle(FeedbackSession $session): RedirectResponse
    {
        $session->reshuffle();

        return redirect()->route('sessions.show', $session)->with('status', 'Shaken. Here’s a fresh draw.');
    }
}
