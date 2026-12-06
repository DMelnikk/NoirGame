<?php

namespace App\Models;

use App\Enums\KnowledgeSource;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SuspectKnowledge extends Pivot
{
    /**
     * Get the attributes that should be cast
     *
     * @return array|string[]|\Stringable[]
     */
    protected function casts(): array
    {
        return [
            'source' => KnowledgeSource::class,
            'willing_to_share' => 'boolean',
        ];
    }
}
