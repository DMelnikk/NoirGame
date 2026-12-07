<?php

namespace App\Models;

use App\Enums\Locale;
use App\Enums\MessageRole;
use Database\Factories\InterrogationMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['role', 'content', 'locale', 'presented_clue_id'])]
class InterrogationMessage extends Model
{
    /** @use HasFactory<InterrogationMessageFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => MessageRole::class,
            'locale' => Locale::class,
        ];
    }

    /**
     * @return BelongsTo<Interrogation, $this>
     */
    public function interrogation(): BelongsTo
    {
        return $this->belongsTo(Interrogation::class);
    }

    /**
     * @return BelongsTo<Clue, $this>
     */
    public function presentedClue(): BelongsTo
    {
        return $this->belongsTo(Clue::class, 'presented_clue_id');
    }
}
