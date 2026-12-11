<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForensicCase extends Model
{
    protected $table = 'forensic_cases';

    protected $fillable = [
        'case_code',
        'title',
        'id_category',
        'ambient_temp',
        'body_weight',
        'rectal_temp',
        'correction_factor',
        'true_pmi_hours',
        'cause_of_death',
        'scenario_desc',
        'forensic_note',
        'image_base64',
    ];

    protected $casts = [
        'ambient_temp'      => 'float',
        'body_weight'       => 'float',
        'rectal_temp'       => 'float',
        'correction_factor' => 'float',
        'true_pmi_hours'    => 'float',
    ];

    /**
     * Relasi Many-to-One: Setiap kasus forensik berada pada satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
    }

    /**
     * Relasi One-to-Many: Satu kasus forensik memiliki banyak catatan inspeksi/otopsi AR.
     */
    public function autopsyLogs(): HasMany
    {
        return $this->hasMany(AutopsyLog::class, 'forensic_case_id', 'id');
    }
}
