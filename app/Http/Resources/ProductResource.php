<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            // Product information
            'id' => $this->id,
            'user_id' => $this->user_id,
            'category_id' => $this->category_id,

            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,

            // Pricing
            'price' => $this->price,
            'currency' => $this->currency,
            'price_type' => $this->price_type,

            // Product details
            'condition' => $this->condition,
            'status' => $this->status,

            // Location
            'county' => $this->county,
            'town' => $this->town,
            'area' => $this->area,

            // Contact preferences
            'contact_preferences' => $this->contact_preferences,

            // Moderation
            'reviewed_by' => $this->reviewed_by,
            'rejection_reason' => $this->rejection_reason,
            'reviewed_at' => $this->reviewed_at,
            'published_at' => $this->published_at,
            'expires_at' => $this->expires_at,

            // Statistics
            'views_count' => $this->views_count,

            // Timestamps
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,

            // Relationships
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                ];
            }),

            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                ];
            }),

            'images' => ProductImageResource::collection(
                $this->whenLoaded('images')
            ),

            'attribute_values' => ProductAttributeValueResource::collection(
                $this->whenLoaded('attributeValues')
            ),
        ];
    }
}
