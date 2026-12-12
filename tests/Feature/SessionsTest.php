<?php

use App\Models\FeedbackSession;

it('shows the home page with a button to start a session', function () {
    $this->get('/')->assertOk()->assertSee('Start a session');
});

it('starts a session at a seven character link', function () {
    $response = $this->post('/s');

    $session = FeedbackSession::sole();
    expect($session->code)->toMatch('/^[a-z2-9]{7}$/');
    $response->assertRedirect("/s/{$session->code}");
    $this->get("/s/{$session->code}")->assertOk()->assertSee('Nobody here yet');
});

it('shows a kind not-found page for an unknown session', function () {
    $this->get('/s/zzzzzzz')->assertNotFound();
});

it('adds a person with a name and email', function () {
    $session = FeedbackSession::start();

    $this->post("/s/{$session->code}/people", ['name' => 'Ada', 'email' => ' Ada@Example.com '])
        ->assertRedirect("/s/{$session->code}");

    expect($session->participants()->sole()->only('name', 'email'))
        ->toBe(['name' => 'Ada', 'email' => 'ada@example.com']);
});

it('needs a name, and an email only if one is given must be valid', function () {
    $session = FeedbackSession::start();

    $this->post("/s/{$session->code}/people", ['name' => '', 'email' => 'nope'])
        ->assertSessionHasErrors(['name', 'email']);
    expect($session->participants()->count())->toBe(0);
});

it('adds a person with just a name', function () {
    $session = FeedbackSession::start();

    $this->post("/s/{$session->code}/people", ['name' => 'Ada', 'email' => '  '])->assertSessionHasNoErrors();
    $this->post("/s/{$session->code}/people", ['name' => 'Ben'])->assertSessionHasNoErrors();

    expect($session->participants()->pluck('email')->all())->toBe([null, null]);
    $this->get("/s/{$session->code}")->assertSee('Ada')->assertSee('Ben');
});

it('does not add the same email twice to a session', function () {
    $session = FeedbackSession::start();
    $session->participants()->create(['name' => 'Ada', 'email' => 'ada@example.com']);

    $this->post("/s/{$session->code}/people", ['name' => 'Ada again', 'email' => 'ADA@example.com'])
        ->assertSessionHasErrors('email');
    expect($session->participants()->count())->toBe(1);
});

it('lets the same email join different sessions', function () {
    $a = FeedbackSession::start();
    $b = FeedbackSession::start();

    $this->post("/s/{$a->code}/people", ['name' => 'Ada', 'email' => 'ada@example.com']);
    $this->post("/s/{$b->code}/people", ['name' => 'Ada', 'email' => 'ada@example.com'])->assertSessionHasNoErrors();
});

it('shows who gets feedback from whom', function () {
    $session = FeedbackSession::start();
    $session->participants()->create(['name' => 'Ada', 'email' => 'ada@example.com']);
    $session->participants()->create(['name' => 'Ben', 'email' => 'ben@example.com']);

    $this->get("/s/{$session->code}")
        ->assertSee('Everyone gets feedback from 1 person')
        ->assertSeeInOrder(['Ada', 'Gets feedback from', 'Ben', 'Ben', 'Gets feedback from', 'Ada']);
});

it('removes a person from a session', function () {
    $session = FeedbackSession::start();
    $person = $session->participants()->create(['name' => 'Ada', 'email' => 'ada@example.com']);

    $this->delete("/s/{$session->code}/people/{$person->id}")->assertRedirect("/s/{$session->code}");
    expect($session->participants()->count())->toBe(0);
});

it('cannot remove a person through another session’s link', function () {
    $session = FeedbackSession::start();
    $other = FeedbackSession::start();
    $person = $session->participants()->create(['name' => 'Ada', 'email' => 'ada@example.com']);

    $this->delete("/s/{$other->code}/people/{$person->id}")->assertNotFound();
    expect($session->participants()->count())->toBe(1);
});

it('shakes the hat for a new draw', function () {
    $session = FeedbackSession::start();
    $seed = $session->seed;

    $this->post("/s/{$session->code}/shuffle")->assertRedirect("/s/{$session->code}");
    expect($session->fresh()->seed)->not->toBe($seed);
});

it('asks search engines not to index sessions', function () {
    $session = FeedbackSession::start();

    $this->get("/s/{$session->code}")->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('has about and privacy pages', function () {
    $this->get('/about')->assertOk()->assertSee('Shake the hat');
    $this->get('/privacy')->assertOk()->assertSee('Autoriteit Persoonsgegevens');
});
