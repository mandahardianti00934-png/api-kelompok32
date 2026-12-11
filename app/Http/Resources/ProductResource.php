<?php

namespace App\Http\Resources;

use App\Support\Base64ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transformasi model Product menjadi struktur JSON terstandarisasi termasuk Base64 image.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id_product,
            'nama_produk'  => $this->name_product,
            'stok'         => $this->stock_product,
            'status_stok'  => $this->stock_product > 0 ? 'Tersedia' : 'Habis',
            'harga'        => $this->price_product,
            'harga_rupiah' => 'Rp ' . number_format($this->price_product, 0, ',', '.'),
            'deskripsi'    => $this->desc_product,
            'image_base64' => $this->image_base64,
            'image_meta'   => Base64ImageHelper::inspect($this->image_base64),
            'kategori'     => [
                'id'   => $this->category?->id_category,
                'nama' => $this->category?->category_name,
            ],
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
