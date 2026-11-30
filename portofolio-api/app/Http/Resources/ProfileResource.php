<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'full_name' => $this->full_name,
            'major' => $this->major,
            'tagline' => $this->tagline,
            'bio' => $this->bio,
            'birth_place' => $this->birth_place,
            'birth_date' => $this->birth_date?->toDateString(),
            'education' => $this->education ?? [],
            'interest' => $this->interest,
            'talent' => $this->talent,
            'ambition' => $this->ambition,
            'photo' => $this->photo,
            'email' => $this->email,
        ];
    }
}
