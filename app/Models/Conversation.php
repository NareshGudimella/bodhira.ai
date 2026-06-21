<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = ['user_one_id', 'user_two_id', 'last_message_at'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    /**
     * Find or create the single conversation between two users. Ids are
     * normalised (smaller first) so the (a,b) and (b,a) pair map to the
     * same row — guaranteeing one unique chat_id per pair.
     */
    public static function between(int $userA, int $userB): self
    {
        $one = min($userA, $userB);
        $two = max($userA, $userB);

        return static::firstOrCreate(
            ['user_one_id' => $one, 'user_two_id' => $two],
        );
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function hasParticipant(int $userId): bool
    {
        return $this->user_one_id === $userId || $this->user_two_id === $userId;
    }

    /**
     * The participant who is NOT the given user.
     */
    public function other(int $userId): ?User
    {
        $this->loadMissing('userOne', 'userTwo');

        return $this->user_one_id === $userId ? $this->userTwo : $this->userOne;
    }
}
