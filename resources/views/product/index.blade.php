<x-App>
    <x-slot:title>{{ $title }}</x-slot:title>

    <style>
        .table th {
            white-space: nowrap;
            padding: 10px 12px !important;
        }
        .table td {
            padding: 10px 12px !important;
        }
    </style>

    @if(session('success'))
        <div class="alert alert-success mt-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow border-0 rounded-4 p-4 mt-4 bg-white">
        <h4 class="mb-1">🛍️ Daftar Product</h4>
        <p class="text-muted mb-4">Lihat semua produk UMKM kamu di sini</p>

        <a class="btn btn-success mb-3 px-4 rounded-3" href="{{ route('products.create') }}" role="button">+ Create Product</a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle" style="width: 100%;">
                <thead>
                    <tr class="table-success">
                        <th scope="col" style="width: 40px;">#</th>
                        <th scope="col">Name Product</th>
                        <th scope="col">Category</th>
                        <th scope="col">SKU</th>
                        <th scope="col">Price</th>
                        <th scope="col" style="width: 60px;">Stock</th>
                        <th scope="col" style="width: 30%;">Description</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="min-width: 210px; white-space: nowrap;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ Str::limit($product->description, 50) }}</td>
                        <td>{{ $product->status }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-success btn-sm">Detail</a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin mau hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
</form>
                            </div>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</x-App>