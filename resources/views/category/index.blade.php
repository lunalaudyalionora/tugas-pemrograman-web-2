<x-App>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card p-4 mt-4 shadow-sm">
        <div class="mb-3">
            <h3 class="fw-bold mb-1">🗂️ Daftar Category</h3>
            <small class="text-muted">Kelola kategori produk UMKM untuk memudahkan pelanggan mencari produk</small>
        </div>
        @if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
        <table class="table table-bordered mt-3 text-center align-middle">
            <thead>
                <tr>
                    <th colspan="7" class="text-center bg-success" style="border-radius: 6px; padding: 6px !important;">
                        <a href="/category/create" class="text-decoration-none fw-bold text-white" style="display:block; width:100%; font-size: 14px;">
                            + Create Category
                        </a>
                    </th>
                </tr>
                    <td colspan="7" style="height: 10px; border: none; background: transparent;"></td>
                </tr>
                <tr class="table-success">
                    <th>#</th>
                    <th class="text-start">Name Category</th>
                    <th class="text-start">Slug</th>
                    <th class="text-start">Description</th>
                    <th>Icon</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($category as $cat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-bold text-start">{{ $cat->name }}</td>
                    <td class="text-start">{{ $cat->slug }}</td>
                    <td class="text-start">{{ $cat->description }}</td>
                    <td style="font-size: 24px; text-align: center;">{{ $cat->icon }}</td>
                    <td><span class="badge bg-success px-3 py-2">aktif</span></td>

                    <td class="text-center">
                        <a href="/category/{{ $cat->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                       <a href="/category/{{ $cat->id }}" class="btn btn-sm text-white bg-success">Detail</a>
                        <form action="/category/{{ $cat->id }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin mau hapus Category {{ $cat->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-App>