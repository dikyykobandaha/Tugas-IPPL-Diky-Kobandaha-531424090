<?php

namespace App\Http\Requests;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isUpdate = $this->route('menu') !== null;

        return [
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'description' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'availability' => ['required', Rule::in(array_keys(Menu::AVAILABILITY_OPTIONS))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'name.max' => 'Nama menu maksimal 150 karakter.',
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'description.required' => 'Deskripsi menu wajib diisi.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka, tanpa titik atau koma.',
            'price.min' => 'Harga tidak boleh bernilai negatif.',
            'price.max' => 'Harga terlalu besar.',
            'image.required' => 'Foto menu wajib diunggah.',
            'image.image' => 'File foto menu harus berupa gambar.',
            'image.mimes' => 'Foto menu harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto menu maksimal 2 MB.',
            'availability.required' => 'Status ketersediaan wajib dipilih.',
            'availability.in' => 'Status ketersediaan tidak valid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama menu',
            'category_id' => 'kategori',
            'description' => 'deskripsi',
            'price' => 'harga',
            'image' => 'foto menu',
            'availability' => 'status ketersediaan',
        ];
    }
}
