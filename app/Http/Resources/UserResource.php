<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->when($this->id === $request->user()?->id, $this->email),  //$this->id — the ID of the model being transformed (e.g., the user being returned). $request->user()?->id — the ID of the currently authenticated user making the API request. The ?-> is PHP’s null-safe operator, so if no user is authenticated, it won’t cause an error.
            'profile_photo_url' => $this->profile_photo_url,
            'updated_at' => $this->updated_at,
            'created_at' => $this->created_at,
        ];
    }
}
