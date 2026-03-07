<?php

namespace App\Http\Resources\Api\v1\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** * Scribe automatic ei resource structure detect kore docs-e response example toiri korbe.
         */
        return [
            'admin_id'      => $this->id,
            'full_name'     => $this->name,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'account_type'  => $this->user_type, // 'admin'
            'current_status'=> $this->status,    // 'active', 'inactive', 'banned'

            // Spatie Roles and Permissions
            'roles'         => $this->getRoleNames(), // Role names-er array return korbe
            'permissions'   => $this->getAllPermissions()->pluck('name'), // Shob permission-er list

            'meta' => [
                'created_at' => $this->created_at->toDateTimeString(),
                'updated_at' => $this->updated_at->diffForHumans(),
            ]
        ];
    }
}
