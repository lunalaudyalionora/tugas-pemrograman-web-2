<x-App>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card p-4 mt-4 shadow-sm">
        <div class="mb-3">
            <h3 class="fw-bold mb-1">🗂️ Daftar Category</h3>
            <small class="text-muted">Kelola kategori produk UMKM untuk memudahkan pelanggan mencari produk</small>
        </div>
        
        <table class="table table-bordered mt-3 text-center align-middle">
            <thead>
                <tr class="table-success">
                    <th>#</th>
                    <th class="text-start">Name Category</th>
                    <th class="text-start">Slug</th>
                    <th class="text-start">Description</th>
                    <th>Icon</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($category as $cat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-bold text-start">{{ $cat->name }}</td>
                    <td class="text-start">{{ $cat->slug }}</td>
                    <td class="text-start">{{ $cat->description }}</td>
                    <td style="font-size: 24px">
                        @if($cat->name == 'Kuliner') 🍜
                        @elseif($cat->name == 'Minuman') 🥤
                        @elseif($cat->name == 'Fashion') 👗
                        @elseif($cat->name == 'Jasa') 🛠️
                        @elseif($cat->name == 'Kerajinan') 🎨
                        @else 📦
                        @endif
                    </td>
                    <td><span class="badge bg-success px-3 py-2">aktif</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-App>