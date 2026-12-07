<?php

use App\Models\Clue;
use App\Models\Suspect;

it('hides where the clue points when serialized', function () {
    $clue = Clue::factory()->redHerring()->pointingTo(Suspect::factory()->create())->create();

    $attributes = $clue->fresh()->toArray();

    expect(array_keys($attributes))->toEqualCanonicalizing([
        'id', 'case_file_id', 'type', 'title', 'description', 'location', 'created_at', 'updated_at',
    ]);
});

it('keeps the clue when the suspect it points to is deleted', function () {
    $suspect = Suspect::factory()->create();
    $clue = Clue::factory()->pointingTo($suspect)->create();

    $suspect->delete();

    expect($clue->fresh()->points_to_suspect_id)->toBeNull();
});
