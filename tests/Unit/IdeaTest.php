<?php

use App\Models\Idea;
use App\Models\User;

test('it belongs to a user', function (): void {
    $idea = Idea::factory()->create();
    expect($idea->user)->toBeInstanceOf(User::class);
});
test('it should have steps', function (): void {
    $idea = Idea::factory()->create();
    expect($idea->steps)->toBeEmpty();
    $idea->steps()->create(['description' => 'Do something']);
    expect($idea->fresh()->steps)->toHaveCount(1);
});

test('the description to be formatted', function (): void {
    $idea = new Idea(['description' => 'Hello *world*']);
    expect($idea->formattedDescription)->toEqual("<p>Hello <em>world</em></p>\n");
});
