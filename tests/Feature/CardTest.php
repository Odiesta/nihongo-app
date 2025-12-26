<?php

use App\Models\User;
use App\Models\Deck;
use App\Models\Card;

test('it creates a card with default SRS values', function () {
    // 1. Arrange: Create a User and a Deck
    $user = User::factory()->create();
    $deck = Deck::factory()->create(['user_id' => $user->id]);

    // 2. Act: Create a Card linked to that deck
    $card = Card::create([
        'deck_id' => $deck->id,
        'front' => '猫',
        'back' => 'Cat',
        'reading' => 'Neko',
    ]);

    $card->refresh();

    // 3. Assert: Check if the database has the card AND the default defaults
    expect($card->front)->toBe('猫');
    expect($card->ease_factor)->toBe('2.50'); // Default value check
    expect($card->repetition)->toBe(0);
});
