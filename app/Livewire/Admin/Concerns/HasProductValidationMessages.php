<?php

namespace App\Livewire\Admin\Concerns;

trait HasProductValidationMessages
{
    /**
     * Validation error messages in Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'name.min' => 'Nama buah minimal 3 karakter.',
            'name.max' => 'Nama buah maksimal 255 karakter.',
            'price.min' => 'Harga minimal Rp 100.',
            'price.max' => 'Harga maksimal Rp 100.000.000.',
            'stock.min' => 'Stok akhir tidak boleh negatif (minimal 0).',
            'stock.max' => 'Stok maksimal 100.000.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'image.required' => 'Foto produk wajib diunggah.',
            'image.image' => 'File harus berupa gambar (JPG, JPEG, PNG, atau WEBP).',
            'image.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB (2048 KB).',
            'stockAmount.min' => 'Stok akhir tidak boleh negatif (minimal 0).',
            'stockAmount.max' => 'Stok akhir maksimal 100.000.',
            'stockAmount.not_in' => 'Jumlah penyesuaian stok tidak boleh 0.',
            'stockAmount.between' => 'Jumlah penyesuaian stok harus di antara -100.000 dan 100.000.',
            'stockMode.in' => 'Mode kelola stok tidak valid.',
            'unit.in' => 'Satuan jual produk tidak valid.',
        ];
    }

    /**
     * Human-readable validation attribute names in Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'name' => 'Nama buah',
            'price' => 'Harga',
            'stock' => 'Stok',
            'unit' => 'Satuan jual',
            'description' => 'Deskripsi',
            'is_active' => 'Status aktif',
            'image' => 'Foto produk',
            'stockMode' => 'Mode kelola stok',
            'stockAmount' => 'Jumlah stok',
        ];
    }
}
