@extends('layouts.app', ['title' => 'Session '.$session->code])

@section('content')
<header class="flex items-baseline justify-between gap-4 mb-8">
    <a href="{{ route('home') }}" class="font-serif text-2xl tracking-tight">the feedback hat</a>
    <span class="text-sm text-muted">Session <span class="font-mono">{{ $session->code }}</span></span>
</header>

<section class="mb-8 rounded-lg border border-line p-4 flex flex-wrap items-center gap-3 justify-between">
    <p class="text-sm text-muted">Anyone with this link can see and change the session.</p>
    <button type="button" data-copy="{{ route('sessions.show', $session) }}"
            class="text-sm rounded-md border border-line px-3 py-1.5 hover:border-ink cursor-pointer">Copy link</button>
</section>

<section class="mb-10">
    <h2 class="text-lg font-semibold mb-3">Add someone</h2>
    <form method="POST" action="{{ route('sessions.people.store', $session) }}" class="flex flex-col sm:flex-row gap-2">
        @csrf
        <label class="sr-only" for="name">Name</label>
        <input id="name" name="name" value="{{ old('name') }}" placeholder="Name" required autofocus
               class="flex-1 rounded-md border-line bg-paper text-ink placeholder:text-muted focus:border-accent focus:ring-accent">
        <label class="sr-only" for="email">Email (optional)</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Email (optional)"
               class="flex-1 rounded-md border-line bg-paper text-ink placeholder:text-muted focus:border-accent focus:ring-accent">
        <button class="rounded-md bg-ink text-paper px-4 py-2 font-medium hover:opacity-90 cursor-pointer">Add</button>
    </form>
    @if ($errors->any())
        <p class="mt-2 text-sm text-accent">{{ $errors->first() }}</p>
    @endif
</section>

<section>
    <div class="flex items-baseline justify-between gap-4 mb-3">
        <h2 class="text-lg font-semibold">Who gets feedback from whom</h2>
        @if ($people->count() > 2)
            <form method="POST" action="{{ route('sessions.shuffle', $session) }}">
                @csrf
                <button class="text-sm text-muted hover:text-ink underline underline-offset-2 cursor-pointer">Shake the hat</button>
            </form>
        @endif
    </div>

    @if (session('status'))
        <p class="mb-3 text-sm text-muted">{{ session('status') }}</p>
    @endif

    @if ($people->isEmpty())
        <p class="text-muted">Nobody here yet. Add two or more people and the hat will pair them up.</p>
    @else
        @if ($people->count() === 1)
            <p class="mb-4 text-muted">Add one more person and the hat will pair you up.</p>
        @else
            <p class="mb-4 text-sm text-muted">
                Everyone gets feedback from {{ $perPerson }} {{ Str::plural('person', $perPerson) }}
                and gives feedback to {{ $perPerson }}.
            </p>
        @endif

        <ul class="divide-y divide-line border-y border-line">
            @foreach ($people as $row)
                <li class="py-3 flex gap-4 justify-between">
                    <div class="min-w-0">
                        <p class="font-medium">{{ $row['person']->name }}
                            @if ($row['person']->email)
                                <span class="font-normal text-sm text-muted break-all">{{ $row['person']->email }}</span>
                            @endif</p>
                        @if ($row['from']->isNotEmpty())
                            <p class="text-sm"><span class="text-muted">Gets feedback from</span>
                                {{ $row['from']->pluck('name')->join(', ', ' and ') }}</p>
                            <p class="text-sm"><span class="text-muted">Gives feedback to</span>
                                {{ $row['to']->pluck('name')->join(', ', ' and ') }}</p>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('sessions.people.destroy', [$session, $row['person']]) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-muted hover:text-ink cursor-pointer"
                                aria-label="Remove {{ $row['person']->name }}">Remove</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@endsection
