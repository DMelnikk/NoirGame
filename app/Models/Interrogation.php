<?php

namespace App\Models;

use Database\Factories\InterrogationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['suspect_id', 'stress'])]
class Interrogation extends Model
{
    /** @use HasFactory<InterrogationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stress' => 'integer',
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

    /**
     * @return HasMany<InterrogationMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(InterrogationMessage::class);
    }
}
