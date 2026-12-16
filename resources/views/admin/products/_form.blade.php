
<div class="row">
    {{-- Nama Produk --}}
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Nama Produk</label>
        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $product->name) }}"
            placeholder="Masukkan nama produk"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kategori --}}
    <div class="col-md-6 mb-3">
        <label for="category" class="form-label">Kategori</label>
        <select
            name="category"
            id="category"
            class="form-select @error('category') is-invalid @enderror"
            required
        >
            <option value="">Pilih Kategori</option>
            @foreach (\App\Models\Product::CATEGORIES as $category => $icon)
                <option value="{{ $category }}" @selected(old('category', $product->category) == $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Harga --}}
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Harga</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input
                type="number"
                name="price"
                id="price"
                class="form-control @error('price') is-invalid @enderror"
                value="{{ old('price', $product->price) }}"
                min="0"
                placeholder="100000"
                required
            >
        </div>
        @error('price')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Stok --}}
    <div class="col-md-6 mb-3">
        <label for="stock" class="form-label">Stok</label>
        <input
            type="number"
            name="stock"
            id="stock"
            class="form-control @error('stock') is-invalid @enderror"
            value="{{ old('stock', $product->stock) }}"
            min="0"
            placeholder="Masukkan jumlah stok"
            required
        >
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="col-12 mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea
            name="description"
            id="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="4"
            placeholder="Masukkan deskripsi produk"
        >{{ old('description', $product->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

