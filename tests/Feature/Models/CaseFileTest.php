<?php

use App\Models\CaseFile;
use App\Models\Suspect;
use Illuminate\Support\Facades\App;

it('returns its own murderer among the suspects', function () {
    CaseFile::factory()->withSuspects()->create();
    $caseFile = CaseFile::factory()->has(Suspect::factory()->count(2))->create();
    $murderer = Suspect::factory()->murderer()->for($caseFile)->create();

    $foundMurderer = $caseFile->murderer;

    expect($foundMurderer->is($murderer))->toBeTrue();
});

it('returns the title in the current locale', function () {
    $caseFile = CaseFile::factory()->create([
        'title' => ['en' => 'Death at Dawn', 'ru' => 'Смерть на рассвете'],
    ]);

    App::setLocale('ru');

    expect($caseFile->title)->toBe('Смерть на рассвете');
});

it('falls back to English when a translation is missing', function () {
    $caseFile = CaseFile::factory()->create([
        'title' => ['en' => 'The Silent Witness'],
    ]);

    App::setLocale('ro');

    expect($caseFile->title)->toBe('The Silent Witness');
});

it('hides the solution summary when serialized', function () {
    $caseFile = CaseFile::factory()->create();

    $attributes = $caseFile->fresh()->toArray();

    expect(array_keys($attributes))->toEqualCanonicalizing([
        'id', 'status', 'title', 'setting', 'victim_name', 'cause_of_death',
        'time_of_death', 'crime_scene', 'created_at', 'updated_at',
    ]);
});

it('deletes its suspects, timeline and clues together with the case', function () {
    $caseFile = CaseFile::factory()->withSuspects()->hasTimelineEvents(2)->hasClues(2)->create();

    $caseFile->delete();

    $this->assertDatabaseEmpty('suspects');
    $this->assertDatabaseEmpty('timeline_events');
    $this->assertDatabaseEmpty('clues');
});
