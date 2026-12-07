<?php

use App\Enums\KnowledgeSource;
use App\Models\Suspect;
use App\Models\TimelineEvent;

it('hides the murderer flag, secret and alibi when serialized', function () {
    $suspect = Suspect::factory()->murderer()->create();

    $attributes = $suspect->fresh()->toArray();

    expect(array_keys($attributes))->toEqualCanonicalizing([
        'id', 'case_file_id', 'name', 'age', 'occupation', 'relationship_to_victim',
        'public_bio', 'personality', 'composure', 'portrait_path', 'created_at', 'updated_at',
    ]);
});

it('tells how the suspect learned about an event', function () {
    $suspect = Suspect::factory()->create();
    $event = TimelineEvent::factory()->for($suspect->caseFile)->create();
    $suspect->knownEvents()->attach($event, [
        'source' => KnowledgeSource::Heard,
        'willing_to_share' => false,
    ]);

    $knowledge = $suspect->knownEvents()->sole()->knowledge;

    expect($knowledge->source)->toBe(KnowledgeSource::Heard)
        ->and($knowledge->willing_to_share)->toBeFalse();
});
