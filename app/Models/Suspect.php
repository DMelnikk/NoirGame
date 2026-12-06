<?php

namespace App\Models;

use Database\Factories\SuspectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable(['name', 'age', 'occupation', 'relationship_to_victim', 'public_bio', 'personality', 'composure', 'portrait_path', 'is_murderer', 'secret', 'alibi_claim', 'alibi_truth'])]
#[Hidden(['is_murderer', 'secret', 'alibi_claim', 'alibi_truth'])]
#[Translatable(['name', 'occupation', 'relationship_to_victim', 'public_bio'])]
class Suspect extends Model
{
    /** @use HasFactory<SuspectFactory> */
    use HasFactory, HasTranslations;

    /**
     * Get the attributes that should be cast
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'composure' => 'integer',
            'is_murderer' => 'boolean',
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
     * Timeline events this suspect knows about.
     *
     * @return BelongsToMany<TimelineEvent, $this, SuspectKnowledge, 'knowledge'>
     */
    public function knownEvents(): BelongsToMany
    {
        return $this->belongsToMany(TimelineEvent::class, 'suspect_knowledge')
            ->using(SuspectKnowledge::class)
            ->as('knowledge')
            ->withPivot('source', 'willing_to_share');
    }

}
