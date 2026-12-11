<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutopsyLog extends Model
{
    protected $table = 'autopsy_logs';

    protected $fillable = [
        'forensic_case_id',
        'room_code',
        'slot',
        'source',
        'finding_summary',
        'measured_temp',
        'estimated_pmi',
        'accuracy_score',
        'evidence_base64',
    ];

    protected $casts = [
        'measured_temp'  => 'float',
        'estimated_pmi'  => 'float',
        'accuracy_score' => 'integer',
    ];

    /**
     * Relasi Many-to-One: Setiap log inspeksi AR terkait ke satu kasus forensik.
     */
    public function forensicCase(): BelongsTo
    {
        return $this->belongsTo(ForensicCase::class, 'forensic_case_id', 'id');
    }
}
