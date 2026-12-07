<?php

use App\Models\Clue;
use App\Models\Investigation;
use Illuminate\Database\UniqueConstraintViolationException;

it('rejects a second investigation of the same case by the same player', function () {
    $investigation = Investigation::factory()->create();

    $startAgain = fn () => Investigation::factory()
        ->for($investigation->user)
        ->for($investigation->caseFile)
        ->create();

    expect($startAgain)->toThrow(UniqueConstraintViolationException::class);
});

it('returns discovered clues in the order they were found', function () {
    $investigation = Investigation::factory()->create();
    [$firstClue, $secondClue] = Clue::factory()->count(2)->for($investigation->caseFile)->create();
    $investigation->discoveredClues()->attach($secondClue);
    $this->travel(5)->minutes();
    $investigation->discoveredClues()->attach($firstClue);

    $clueIds = $investigation->discoveredClues->modelKeys();

    expect($clueIds)->toBe([$secondClue->id, $firstClue->id]);
});
