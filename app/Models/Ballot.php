<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ballot extends Model
{
    use HasVersion4Uuids;

    public $timestamps = false;

    protected $fillable = [
        'election_id',
        'candidate_id',
        'is_blank_vote',
    ];

    protected function casts(): array
    {
        return [
            'is_blank_vote' => 'boolean',
        ];
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}