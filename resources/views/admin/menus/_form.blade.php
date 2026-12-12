@php($menu = $menu ?? null)

<div class="row g-3 g-xl-4">
    <div class="col-12 col-lg-8">
        <div class="panel panel-form">
            <h2 class="panel-form-title">Informasi Menu</h2>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $menu->name ?? '') }}"
                       placeholder="Contoh: Nasi Goreng Kampung" required maxlength="150">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected((string) old('category_id', $menu->category_id ?? '') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="price" class="form-label">Harga <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" id="price" name="price" min="0" step="500"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $menu ? (int) $menu->price : '') }}"
                               placeholder="25000" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-text">Tulis angka saja, contoh 25000. Harga tidak boleh negatif.</div>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label for="availability" class="form-label">Status Ketersediaan <span class="text-danger">*</span></label>
                <select id="availability" name="availability"
                        class="form-select @error('availability') is-invalid @enderror" required>
                    @foreach (\App\Models\Menu::AVAILABILITY_OPTIONS as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('availability', $menu->availability ?? \App\Models\Menu::AVAILABILITY_AVAILABLE) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('availability')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Menu tidak tersedia tetap tampil di halaman pelanggan dengan label "Tidak tersedia".</div>
            </div>

            <div class="mb-0">
                <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="4" maxlength="1000"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Jelaskan bahan atau rasa menu secara singkat." required>{{ old('description', $menu->description ?? '') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="panel panel-form">
            <h2 class="panel-form-title">Foto Menu</h2>

            <div class="image-preview-box">
                <img src="{{ $menu?->image_url ?? asset('assets/img/menu-placeholder.jpg') }}"
                     alt="Pratinjau foto menu" data-image-preview>
            </div>

            <label for="image" class="form-label">
                Pilih Foto @unless ($menu) <span class="text-danger">*</span> @endunless
            </label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                   class="form-control @error('image') is-invalid @enderror" data-image-input>
            @error('image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="form-text">
                Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                @if ($menu)
                    Kosongkan jika tidak ingin mengganti foto.
                @endif
            </div>
        </div>
    </div>
</div>
