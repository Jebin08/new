<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ApplicantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'photo'      => $this->photo
                                ? Storage::disk('public')->url($this->photo)
                                : null,
            'state'      => new StateResource($this->whenLoaded('stateMaster')),
            'district'   => new DistrictResource($this->whenLoaded('districtMaster')),
            'deleted_at' => $this->deleted_at?->toDateTimeString(),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
