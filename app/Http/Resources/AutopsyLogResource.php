<?php

namespace App\Http\Resources;

use App\Support\Base64ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AutopsyLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'forensic_case_id' => $this->forensic_case_id,
            'case_code'        => $this->forensicCase?->case_code,
            'case_title'       => $this->forensicCase?->title,
            'room_code'        => $this->room_code,
            'slot'             => $this->slot,
            'source'           => $this->source,
            'finding_summary'  => $this->finding_summary,
            'measured_temp'    => $this->measured_temp,
            'estimated_pmi'    => $this->estimated_pmi,
            'accuracy_score'   => $this->accuracy_score,
            'evidence_base64'  => $this->evidence_base64,
            'evidence_meta'    => Base64ImageHelper::inspect($this->evidence_base64),
            'created_at'       => $this->created_at?->toIso8601String(),
            'updated_at'       => $this->updated_at?->toIso8601String(),
        ];
    }
}
