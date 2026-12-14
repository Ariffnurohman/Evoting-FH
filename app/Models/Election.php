<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Election extends Model
{
    protected $fillable = [
        'name',
        'type',
        'academic_year',
        'description',
        'status',
        'starts_at',
        'ends_at',
        'results_published_at',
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

    public function ballots(): HasMany
    {
        return $this->hasMany(Ballot::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(VoterParticipation::class);
    }

    public function voterParticipations(): HasMany
    {
        return $this->hasMany(VoterParticipation::class);
    }

    /**
     * Menentukan fase jadwal pemilihan saat ini:
     * 'upcoming' (menuju mulai), 'ongoing' (sedang berlangsung), 'ended' (selesai), 'unscheduled' (belum dijadwalkan).
     */
    public function getPhaseAttribute(): string
    {
        $now = Carbon::now();

        if ($this->status === 'closed') {
            return 'ended';
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return 'ended';
        }

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return 'upcoming';
        }

        if ($this->status === 'open') {
            return 'ongoing';
        }

        return 'unscheduled';
    }
}