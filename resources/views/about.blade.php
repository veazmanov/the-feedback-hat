@extends('layouts.app', ['title' => 'About'])

@section('content')
<a href="{{ route('home') }}" class="font-serif text-2xl tracking-tight">the feedback hat</a>
<div class="mt-8 space-y-4 leading-relaxed">
    <h1 class="text-xl font-semibold">About</h1>
    <p>The feedback hat pairs people up to give each other feedback. Start a session, add everyone’s
        name, and their email if you like, and it works out who gives feedback to whom.</p>
    <p>Everyone gets feedback from three other people, or fewer when the group is small: two people
        each get feedback from the other, and three people each get feedback from the other two.
        Everyone also gives as much feedback as they get, so nobody ends up with more to write than
        anyone else. Nobody is ever asked for feedback on themselves.</p>
    <p>The pairing is a random draw. It stays put until someone joins or leaves, or until you press
        “Shake the hat” for a new draw.</p>
    <p>There are no accounts. Each session lives at its own hard-to-guess link, and anyone who has the
        link can see and change it, so share it only with the group.</p>
    <p>The feedback hat doesn’t send any email. It’s made by <a class="underline" href="https://azmanov.net">Victor Azmanov</a>.</p>
</div>
@endsection
