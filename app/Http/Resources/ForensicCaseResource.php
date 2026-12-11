<?php

namespace App\Http\Resources;

use App\Support\Base64ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ForensicCaseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'case_code'         => $this->case_code,
            'title'             => $this->title,
            'ambient_temp'      => $this->ambient_temp,
            'body_weight'       => $this->body_weight,
            'rectal_temp'       => $this->rectal_temp,
            'correction_factor' => $this->correction_factor,
            'true_pmi_hours'    => $this->true_pmi_hours,
            'cause_of_death'    => $this->cause_of_death,
            'scenario_desc'     => $this->scenario_desc,
            'forensic_note'     => $this->forensic_note,
            'image_base64'      => $this->image_base64,
            'image_meta'        => Base64ImageHelper::inspect($this->image_base64),
            'kategori'          => [
                'id'   => $this->category?->id_category,
                'nama' => $this->category?->category_name,
            ],
            'autopsy_logs_count' => $this->whenCounted('autopsyLogs'),
            'autopsy_logs'       => AutopsyLogResource::collection($this->whenLoaded('autopsyLogs')),
            'created_at'         => $this->created_at?->toIso8601String(),
            'updated_at'         => $this->updated_at?->toIso8601String(),
        ];
    }
}
