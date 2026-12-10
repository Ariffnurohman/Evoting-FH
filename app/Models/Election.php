<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Election extends Model
{
    // status dan results_published_at hanya diubah lewat aksi khusus.
    protected $fillable = [
        'name',
        'type',
        'academic_year',
        'description',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'results_published_at' => 'datetime',
        ];
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(VoterParticipation::class);
    }

    public function ballots(): HasMany
    {
        return $this->hasMany(Ballot::class);
    }
}
