<?php

namespace App\Models;

use App\Enums\ClueType;
use Database\Factories\ClueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable(['type', 'title', 'description', 'location', 'points_to_suspect_id', 'is_red_herring'])]
#[Hidden(['points_to_suspect_id', 'is_red_herring'])]
#[Translatable(['title', 'description', 'location'])]
class Clue extends Model
{
    /** @use HasFactory<ClueFactory> */
    use HasFactory, HasTranslations;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ClueType::class,
            'is_red_herring' => 'boolean',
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
     * @return BelongsTo<Suspect, $this>
     */
    public function pointsToSuspect(): BelongsTo
    {
        return $this->belongsTo(Suspect::class, 'points_to_suspect_id');
    }
}
