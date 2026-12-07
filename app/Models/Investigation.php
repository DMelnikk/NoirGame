<?php

namespace App\Models;

use App\Enums\InvestigationStatus;
use Database\Factories\InvestigationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['case_file_id', 'status', 'finished_at'])]
class Investigation extends Model
{
    /** @use HasFactory<InvestigationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array|string[]|\Stringable[]
     */
    protected function casts(): array
    {
        return [
            'status' => InvestigationStatus::class,
            'finished_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<CaseFile, $this>
     */
    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    /**
     * Clues the player has found, in the order they were discovered.
     *
     * @return BelongsToMany<Clue, $this>
     */
    public function discoveredClues(): BelongsToMany
    {
        return $this->belongsToMany(Clue::class, 'discovered_clues')
            ->withTimestamps()
            ->orderByPivot('created_at');
    }

    /**
     * @return HasMany<Interrogation, $this>
     */
    public function interrogations(): HasMany
    {
        return $this->hasMany(Interrogation::class);
    }

    /**
     * @return HasOne<Accusation, $this>
     */
    public function accusation(): HasOne
    {
        return $this->hasOne(Accusation::class);
    }
}
