<?php

namespace App\Models;

use App\Support\FeedbackHat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Random\Randomizer;

/**
 * A "session" in the UI: a group of people who give each other feedback.
 * Called FeedbackSession in code so it doesn't clash with Laravel's own sessions.
 */
class FeedbackSession extends Model
{
    protected $fillable = ['code', 'seed'];

    /** Letters and digits that can't be mistaken for each other (no l, o, 0, 1). */
    public const ALPHABET = 'abcdefghijkmnpqrstuvwxyz23456789';

    public static function start(): self
    {
        do {
            $code = self::randomString(7);
        } while (self::where('code', $code)->exists());

        return self::create(['code' => $code, 'seed' => Str::random(16)]);
    }

    public static function randomString(int $length): string
    {
        $randomizer = new Randomizer;

        return $randomizer->getBytesFromString(self::ALPHABET, $length);
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class)->orderBy('name');
    }

    public function reshuffle(): void
    {
        $this->update(['seed' => Str::random(16)]);
    }

    /** @return array{perPerson: int, pairs: list<array{from: Participant, to: Participant}>} */
    public function draw(): array
    {
        return FeedbackHat::draw($this->participants, $this->seed);
    }
}
