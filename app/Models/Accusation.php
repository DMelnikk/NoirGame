<?php

namespace App\Models;

use App\Enums\Locale;
use Database\Factories\AccusationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['suspect_id', 'motive', 'reasoning', 'is_correct', 'score', 'verdict', 'locale'])]
class Accusation extends Model
{
    /** @use HasFactory<AccusationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'score' => 'integer',
            'verdict' => 'array',
            'locale' => Locale::class,
        ];
    }

    /**
     * @return BelongsTo<Investigation, $this>
     */
    public function investigation(): BelongsTo
    {
        return $this->belongsTo(Investigation::class);
    }

    /**
     * @return BelongsTo<Suspect, $this>
     */
    public function suspect(): BelongsTo
    {
        return $this->belongsTo(Suspect::class);
    }
}
