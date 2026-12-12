@php($category = $category ?? null)

<div class="mb-3">
    <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $category->name ?? '') }}"
           placeholder="Contoh: Makanan Utama" required maxlength="100">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Nama kategori harus unik dan maksimal 100 karakter.</div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi Singkat</label>
    <textarea id="description" name="description" rows="3" maxlength="255"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Contoh: Hidangan utama dengan porsi kenyang.">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Opsional, maksimal 255 karakter.</div>
</div>
