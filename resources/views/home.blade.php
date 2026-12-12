@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center gap-6">
    <a href="{{ route('home') }}" class="font-serif text-4xl sm:text-5xl tracking-tight">the feedback hat</a>
    <p class="text-lg text-muted">Pull feedback partners out of a hat.</p>
    <form method="POST" action="{{ route('sessions.store') }}">
        @csrf
        <button class="rounded-md bg-ink text-paper px-5 py-2.5 font-medium hover:opacity-90 cursor-pointer">
            Start a session
        </button>
    </form>
    <p class="max-w-sm text-sm text-muted">
        You get a private link. Add everyone’s name (and email, if you like), and each person is given
        two or three people to get feedback from. No accounts, no logging in.
    </p>
</div>
@endsection
