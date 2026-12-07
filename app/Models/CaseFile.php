<?php

namespace App\Models;

use App\Enums\CaseStatus;
use Database\Factories\CaseFileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable(['status', 'title', 'setting', 'victim_name', 'cause_of_death', 'time_of_death',
    'crime_scene', 'solution_summary'])]
#[Hidden(['solution_summary'])]
#[Translatable(['title', 'setting', 'victim_name', 'cause_of_death', 'crime_scene', 'solution_summary'])]
class CaseFile extends Model
{
    /** @use HasFactory<CaseFileFactory> */
    use HasFactory, HasTranslations;

    protected function casts(): array
    {
        return [
            'status' => CaseStatus::class,
            'time_of_death' => 'datetime',
        ];
    }

    public function suspects(): HasMany
    {
        return $this->hasMany(Suspect::class);
    }

    public function murderer(): HasOne
    {
        return $this->hasOne(Suspect::class)->where('is_murderer', true);
    }

    /**
     * @return HasMany<TimelineEvent, $this>
     */
    public function timelineEvents(): HasMany
    {
        return $this->hasMany(TimelineEvent::class);
    }

    /**
     * @return HasMany<Clue, $this>
     */
    public function clues(): HasMany
    {
        return $this->hasMany(Clue::class);
    }

    /**
     * @return HasMany<Investigation, $this>
     */
    public function investigations(): HasMany
    {
        return $this->hasMany(Investigation::class);
    }
}
