<?php

namespace App\Models;

use Database\Factories\TimelineEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable(['happened_at', 'location', 'description'])]
#[Translatable(['location', 'description'])]
class TimelineEvent extends Model
{
    /** @use HasFactory<TimelineEventFactory> */
    use HasFactory, HasTranslations;

    /**
     * Get the attributes that should be cast.
     *
     * @return array|string[]|\Stringable[]
     */
    protected function casts(): array
    {
        return [
            'happened_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<CaseFile, $this>
     */
    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    /**
     * Suspects who know about this event
     *
     * @return BelongsToMany<Suspect, $this, SuspectKnowledge, 'knowledge'>
     */
    public function suspects(): BelongsToMany
    {
        return $this->belongsToMany(Suspect::class, 'suspect_knowledge')
            ->using(SuspectKnowledge::class)
            ->as('knowledge')
            ->withPivot('source', 'willing_to_share');
    }
}
