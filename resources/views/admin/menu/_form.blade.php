@php $isEdit = isset($menu); @endphp
<div class="row g-4">
    <div class="col-lg-7">
        <div class="mb-3">
            <label for="nama_menu" class="form-label">Nama menu</label>
            <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}"
                   class="form-control @error('nama_menu') is-invalid @enderror" maxlength="100">
            @error('nama_menu') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k }}" @selected(old('kategori', $menu->kategori ?? '') === $k)>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" min="0" step="500" value="{{ old('harga', $menu->harga ?? '') }}"
                       class="form-control @error('harga') is-invalid @enderror">
                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="level_pedas" class="form-label">Level pedas</label>
            <select id="level_pedas" name="level_pedas" class="form-select @error('level_pedas') is-invalid @enderror">
                <option value="">Pilih level pedas</option>
                @foreach ($levels as $l)
                    <option value="{{ $l }}" @selected(old('level_pedas', $menu->level_pedas ?? '') === $l)>{{ $l }}</option>
                @endforeach
            </select>
            @error('level_pedas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000"
                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-lg-5">
        <label for="gambar" class="form-label">Gambar menu</label>
        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text mb-3">JPG, PNG, atau WEBP. Maksimal 2 MB.@if($isEdit) Kosongkan jika tidak ingin mengganti gambar.@endif</div>
        <img id="preview" class="preview" alt="Pratinjau gambar" src="{{ $isEdit ? $menu->gambar_url : asset('images/no-image.svg') }}">
    </div>
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-chili"><i class="bi bi-check-lg"></i> {{ $isEdit ? 'Simpan perubahan' : 'Simpan menu' }}</button>
    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

@push('scripts')
<script>
document.getElementById('gambar').addEventListener('change', function () {
    const file = this.files[0];
    if (file) document.getElementById('preview').src = URL.createObjectURL(file);
});
</script>
@endpush
