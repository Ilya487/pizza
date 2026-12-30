<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductImageResource extends JsonResource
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
            'path' => Storage::disk('public')->url($this->path),
            'preview_path' => $this->preview_path ? Storage::disk('public')->url($this->preview_path) : null,
            'main' => $this->is_main
        ];
    }
}
