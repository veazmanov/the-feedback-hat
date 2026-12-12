@extends('layouts.app', ['title' => 'Privacy'])

@section('content')
<a href="{{ route('home') }}" class="font-serif text-2xl tracking-tight">the feedback hat</a>
<div class="mt-8 space-y-4 leading-relaxed">
    <h1 class="text-xl font-semibold">Privacy</h1>
    <p><strong>Who is responsible.</strong> <a class="underline" href="https://azmanov.net">Victor Azmanov</a>,
        in the Netherlands, is the controller for the data in this app.</p>
    <p><strong>What is stored.</strong> For each session: its link code, and the name of each person added
        to it, and their email address if one was given (it’s optional). Nothing else. People are added by whoever has the session link,
        so if you add someone, please let them know.</p>
    <p><strong>Why.</strong> Only to show the group who gives feedback to whom. The app sends no email,
        and the data is never sold or shared.</p>
    <p><strong>Where.</strong> The app and its database are hosted by Hetzner in Nuremberg, Germany.
        There are no analytics and no tracking cookies; a session cookie only keeps forms working.
        The web server keeps an ordinary access log.</p>
    <p><strong>Your rights.</strong> Anyone with the session link can remove a person from it at any time,
        which deletes their name and any email. You can also ask Victor to see, correct or delete your data at
        <a class="underline" href="mailto:{{ config('feedbackhat.contact_email') }}">{{ config('feedbackhat.contact_email') }}</a>.
        If you’re unhappy with how your data is handled, you can complain to the Dutch data protection
        authority, the <a class="underline" href="https://autoriteitpersoonsgegevens.nl">Autoriteit Persoonsgegevens</a>.</p>
</div>
@endsection
