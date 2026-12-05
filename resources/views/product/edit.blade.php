<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="col-md-8 col-lg-6 mx-auto mt-4">
        <div class="card shadow border-0 rounded-4 p-4 bg-white">
            <h3 class="fw-bold text-success">✨ Edit Product</h3>
            <p class="text-muted mb-4">Lengkapi data product di bawah ini</p>

    <form action="{{ route('products.update', $product->id) }}" method="POST" novalidate>
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="fw-semibold">Name Product</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Contoh: Keripik Pisang" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="fw-semibold">Category</label>
        <select name="category_id"
            class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">— Pilih Category —</option>
            @isset($categories)
            @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
    {{ $category->name }}
</option>
            @endforeach
            @endisset
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="fw-semibold">SKU (Kode Product)</label>
        <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}"
            class="form-control @error('sku') is-invalid @enderror" readonly>
        @error('sku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Terisi otomatis dari nama product.</small>
    </div>

    <div class="mb-3">
        <label class="fw-semibold">Price</label>
        <input type="number" name="price" value="{{ old('price', $product->price) }}"
            class="form-control @error('price') is-invalid @enderror"
            placeholder="15000" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="fw-semibold">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
            class="form-control @error('stock') is-invalid @enderror"
            placeholder="10" required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="fw-semibold">Description</label>
        <textarea name="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="3" placeholder="Deskripsi product...">{{ old('description', $product->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status"
            class="form-select @error('status') is-invalid @enderror" required>
            <option value="ready" {{ old('status', $product->status) == 'ready' ? 'selected' : '' }}>Ready</option>
            <option value="habis" {{ old('status', $product->status) == 'habis' ? 'selected' : '' }}>Habis</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-warning px-4 rounded-3">Back</a>
                    <button type="submit" class="btn btn-success px-4 rounded-3">Submit</button>
                </div>
    
            </div>
        </div>

        <script>
            const nameInput = document.getElementById('name');
            const skuInput = document.getElementById('sku');

            nameInput.addEventListener('input', function() {
                let nama = this.value.trim();
                if (nama === '') {
                skuInput.value = '';
                return;
                }
                // Ambil huruf depan tiap kata, contoh: Ayam Geprek -> AG
                let kode = nama.split(' ').map(kata => kata[0]).join('').toUpperCase();
                // Tambah angka random 3 digit biar unik
                let angka = Math.floor(100 + Math.random() * 900);
                skuInput.value = kode + '-' + angka;
            });
        </script>
</x-app>