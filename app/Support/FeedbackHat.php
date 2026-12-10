<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Random\Engine\Xoshiro256StarStar;
use Random\Randomizer;

/**
 * Works out who gives feedback to whom.
 *
 * Everyone gets feedback from k other people, where k = min(3, n - 1):
 * one with two people, two with three people, three with four or more.
 *
 * People are shuffled and sat in a circle; each person gives feedback to the
 * next k people round the circle. So everyone also *gives* exactly k pieces
 * of feedback, nobody is paired with themselves, and nobody is paired with
 * the same person twice.
 *
 * The shuffle is seeded by the session's seed and the people in it, so the
 * draw stays the same between page loads until someone joins, leaves, or
 * the hat is shaken again (which changes the seed).
 */
class FeedbackHat
{
    public const MAX_PER_PERSON = 3;

    public static function perPerson(int $people): int
    {
        return max(0, min(self::MAX_PER_PERSON, $people - 1));
    }

    /**
     * @param  Collection<int, object{id: int}>  $people
     * @return array{perPerson: int, pairs: list<array{from: mixed, to: mixed}>}
     */
    public static function draw(Collection $people, string $seed): array
    {
        $n = $people->count();
        $k = self::perPerson($n);

        if ($k === 0) {
            return ['perPerson' => 0, 'pairs' => []];
        }

        $ordered = $people->sortBy('id')->values()->all();
        $ids = implode(',', array_map(fn ($p) => $p->id, $ordered));
        $engine = new Xoshiro256StarStar(hash('sha256', $seed.'|'.$ids, binary: true));
        $ordered = (new Randomizer($engine))->shuffleArray($ordered);

        $pairs = [];
        foreach ($ordered as $i => $giver) {
            for ($step = 1; $step <= $k; $step++) {
                $pairs[] = ['from' => $giver, 'to' => $ordered[($i + $step) % $n]];
            }
        }

        return ['perPerson' => $k, 'pairs' => $pairs];
    }
}
