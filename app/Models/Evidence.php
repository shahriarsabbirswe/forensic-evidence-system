<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evidence extends Model
{
    use HasFactory;

    protected $table = 'evidence';

    protected $fillable = [
        'investigation_case_id',
        'evidence_number',
        'kind',
        'current_holder_id',
        'device_type',
        'make_model',
        'serial_number',
        'description',
        'source',
        'seized_at',
        'seizure_location',
        'seizing_officer_id',
        'witness_name',
        'source_state',
        'write_blocker',
        'acquisition_method',
        'acquisition_scope',
        'image_format',
        'acquisition_tool',
        'acquisition_tool_version',
        'acquired_by',
        'acquisition_started_at',
        'acquisition_completed_at',
        'acquisition_timezone',
        'acquisition_notes',
        'original_filename',
        'file_path',
        'file_size',
        'sha256_hash',
        'hash_algorithm',
        'hashed_at',
        'storage_locker',
        'status',
        'registered_by',
        'preservation_expires_at',
        'lifecycle_status',
        'retention_until',
        'archived_at',
        'disposed_at',
        'disposal_approved_by',
        'disposal_reason',
    ];

    protected function casts(): array
    {
        return [
            'seized_at' => 'datetime',
            'hashed_at' => 'datetime',
            'acquisition_started_at' => 'datetime',
            'acquisition_completed_at' => 'datetime',
            'preservation_expires_at' => 'date',
            'retention_until' => 'date',
            'archived_at' => 'datetime',
            'disposed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Evidence $evidence) {
            if (empty($evidence->current_holder_id)) {
                $evidence->current_holder_id = $evidence->registered_by ?? auth()->id();
            }
        });
    }

    public function currentHolder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'current_holder_id');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(EvidenceTransfer::class)->latest();
    }

    public function openTransfer(): ?EvidenceTransfer
    {
        return $this->transfers()->whereIn('status', EvidenceTransfer::IN_FLIGHT)->first();
    }

    public function custodyEntries(): HasMany
    {
        return $this->hasMany(CustodyEntry::class)
            ->orderBy('occurred_at')
            ->orderBy('id');
    }

    public function showUrl(): string
    {
        return route('evidence.show', $this);
    }

    public function investigationCase(): BelongsTo
    {
        return $this->belongsTo(InvestigationCase::class);
    }

    public function seizingOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seizing_officer_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function acquiredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acquired_by');
    }

    public function disposalApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disposal_approved_by');
    }

    // FR9: Forensic examination records
    public function forensicExaminations(): HasMany
    {
        return $this->hasMany(ForensicExamination::class)
            ->latest('examined_at');
    }

    public function isDigital(): bool
    {
        return $this->kind === 'digital';
    }

    public function acquisitionDuration(): ?string
    {
        if (! $this->acquisition_started_at || ! $this->acquisition_completed_at) {
            return null;
        }

        return $this->acquisition_started_at
            ->diff($this->acquisition_completed_at)
            ->format('%hh %im');
    }
}
