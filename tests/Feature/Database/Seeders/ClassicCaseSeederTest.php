<?php

use App\Enums\CaseStatus;
use App\Enums\Locale;
use App\Models\CaseFile;
use App\Models\Clue;
use Database\Seeders\ClassicCaseSeeder;

it('seeds a ready case with exactly one murderer', function () {
    $this->seed(ClassicCaseSeeder::class);

    $caseFile = CaseFile::sole();

    expect($caseFile->status)->toBe(CaseStatus::Ready)
        ->and($caseFile->suspects()->count())->toBe(4)
        ->and($caseFile->suspects()->where('is_murderer', true)->count())->toBe(1)
        ->and($caseFile->murderer->getTranslation('name', 'en'))->toBe('Victor Moraru');
});

it('does not create the case twice when run again', function () {
    $this->seed(ClassicCaseSeeder::class);

    $this->seed(ClassicCaseSeeder::class);

    $this->assertDatabaseCount('case_files', 1);
});

it('translates every player-visible field into all game locales', function () {
    $this->seed(ClassicCaseSeeder::class);

    $caseFile = CaseFile::with(['suspects', 'timelineEvents', 'clues'])->sole();
    $models = collect([$caseFile])
        ->concat($caseFile->suspects)
        ->concat($caseFile->timelineEvents)
        ->concat($caseFile->clues);

    foreach ($models as $model) {
        foreach ($model->getTranslatableAttributes() as $attribute) {
            expect(array_keys($model->getTranslations($attribute)))
                ->toEqualCanonicalizing(Locale::values(), $model::class."#{$model->id}.{$attribute}");
        }
    }
});

it('points genuine clues at the murderer and red herrings at innocent suspects', function () {
    $this->seed(ClassicCaseSeeder::class);

    $clues = Clue::with('pointsToSuspect')->whereNotNull('points_to_suspect_id')->get();

    expect($clues)->not->toBeEmpty();
    foreach ($clues as $clue) {
        expect($clue->pointsToSuspect->is_murderer)->toBe(! $clue->is_red_herring, "Clue #{$clue->id}");
    }
});
