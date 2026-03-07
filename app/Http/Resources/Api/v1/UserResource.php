<?php

namespace App\Http\Resources\Api\v1;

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
        /**
         * Customer-der jonno shudhu basic info thakbe.
         * Ekhane kono Role ba Permission-er list thakbe na.
         */
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'phone'         => $this->phone,
            'email'         => $this->email ?? 'Not Provided',
            'type'          => $this->user_type,      // Eita 'customer' hobe
            'status'        => $this->status,         // active, inactive, banned
            'is_verified'   => $this->phone_verified_at !== null,
            'joined_at'     => $this->created_at->format('d M, Y'),
            'meta' => [
                'created_at_human' => $this->created_at->diffForHumans(),
            ]
        ];
    }
}
