<?php

use App\Support\FeedbackHat;
use Illuminate\Support\Collection;

function people(int $n): Collection
{
    return collect(range(1, $n))->map(fn ($i) => (object) ['id' => $i, 'name' => "P$i"]);
}

function countBy(array $pairs, string $side): array
{
    $counts = [];
    foreach ($pairs as $pair) {
        $counts[$pair[$side]->id] = ($counts[$pair[$side]->id] ?? 0) + 1;
    }

    return $counts;
}

it('pairs nobody when there is only one person', function () {
    expect(FeedbackHat::draw(people(1), 'seed')['pairs'])->toBe([]);
});

it('gives each of two people feedback from the other', function () {
    $pairs = FeedbackHat::draw(people(2), 'seed')['pairs'];

    expect($pairs)->toHaveCount(2)
        ->and(countBy($pairs, 'to'))->toEqualCanonicalizing([1 => 1, 2 => 1]);
});

it('gives each of three people feedback from the other two', function () {
    $draw = FeedbackHat::draw(people(3), 'seed');

    expect($draw['perPerson'])->toBe(2)
        ->and(array_values(countBy($draw['pairs'], 'to')))->each->toBe(2);
});

it('gives everyone feedback from three people once there are four or more', function (int $n) {
    $draw = FeedbackHat::draw(people($n), 'seed');

    expect($draw['perPerson'])->toBe(3)
        ->and(countBy($draw['pairs'], 'to'))->toHaveCount($n)
        ->and(array_values(countBy($draw['pairs'], 'to')))->each->toBe(3);
})->with([4, 5, 7, 12, 40]);

it('asks everyone to give as much feedback as they get', function (int $n) {
    $draw = FeedbackHat::draw(people($n), 'seed');

    expect(countBy($draw['pairs'], 'from'))->toHaveCount($n)
        ->and(array_values(countBy($draw['pairs'], 'from')))->each->toBe($draw['perPerson']);
})->with([2, 3, 4, 9, 25]);

it('never asks anyone for feedback on themselves or pairs two people twice', function (int $n) {
    foreach (['a', 'b', 'c', 'd'] as $seed) {
        $pairs = FeedbackHat::draw(people($n), $seed)['pairs'];
        $keys = array_map(fn ($p) => $p['from']->id.'>'.$p['to']->id, $pairs);

        expect(collect($pairs)->every(fn ($p) => $p['from']->id !== $p['to']->id))->toBeTrue()
            ->and(array_unique($keys))->toHaveCount(count($keys));
    }
})->with([2, 3, 4, 5, 6, 10]);

it('gives the same draw for the same seed and a different one after a shake', function () {
    $key = fn ($seed) => array_map(fn ($p) => $p['from']->id.'>'.$p['to']->id, FeedbackHat::draw(people(10), $seed)['pairs']);

    expect($key('one'))->toBe($key('one'))
        ->and($key('one'))->not->toBe($key('two'));
});
