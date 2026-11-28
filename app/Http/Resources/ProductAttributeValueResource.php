<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductAttributeValueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'category_attribute_id' => $this->category_attribute_id,

            'value_text' => $this->value_text,
            'value_number' => $this->value_number,
            'value_boolean' => $this->value_boolean,
            'value_json' => $this->value_json,

            'attribute' => $this->whenLoaded('categoryAttribute', function () {
                return [
                    'id' => $this->categoryAttribute->id,
                    'name' => $this->categoryAttribute->name,
                    'slug' => $this->categoryAttribute->slug,
                    'input_type' => $this->categoryAttribute->input_type,
                ];
            }),
        ];
    }
}
