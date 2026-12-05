<x-app>
<x-slot name="header">
    <h2 class="font-semibold text-lg text-gray-800 leading-tight">
        {{ $title }}
    </h2>
</x-slot>

        <a href="{{ route('products.index') }}" style="color: #166534; text-decoration: none; font-weight: 700; font-size: 13px;">← Semua Produk</a>

        <!-- KOTAK ATAS - JUDUL -->
        <div style="background: #F0FDF4; border-radius: 8px; margin-top: 14px; padding: 18px; border: 1px solid #DCFCE7; display: flex; gap: 16px; align-items: flex-start;">
            <div style="width: 64px; height: 64px; min-width: 64px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 30px; border: 1px solid #DCFCE7;">
                🛍️
            </div>
            <div style="flex: 1;">
                <span style="background: white; color: #166534; border: 1px solid #BBF7D0; font-size: 10px; font-weight: 800; padding: 4px 9px; border-radius: 8px; letter-spacing: 0.5px;">{{ strtoupper($product->category->name) }}</span>
                <h1 style="font-size: 20px; font-weight: 900; color: #14532D; margin: 8px 0 2px 0; line-height: 1.2;">{{ $product->name }}</h1>
                <p style="margin: 0; color: #78716C; font-size: 12px;">SKU: {{ $product->sku }} &nbsp;•&nbsp; ID: #{{ $product->id }}</p>
                @if($product->status == 'ready')
                    <span style="display: inline-block; margin-top: 8px; background: #2e7d4f; color: white; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 8px;">● READY STOCK</span>
                @else
                    <span style="display: inline-block; margin-top: 8px; background: #FEE2E2; color: #991B1B; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 8px;">● HABIS</span>
                @endif
            </div>
            <div style="text-align: right;">
                <div style="font-size: 10px; color: #A8A29E; font-weight: 700;">HARGA</div>
                <div style="font-size: 16px; font-weight: 900; color: #2e7d4f;">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- 3 KOTAK KECIL -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-top: 10px;">
            <div style="background: #F0FDF4; border-radius: 8px; padding: 12px; border: 1px solid #DCFCE7;">
                <div style="font-size: 10px; color: #16A34A; font-weight: 700;">KATEGORI</div>
                <div style="font-weight: 800; margin-top: 3px; color: #14532D; font-size: 13px;">{{ $product->category->name }}</div>
            </div>
            <div style="background: #F0FDF4; border-radius: 8px; padding: 12px; border: 1px solid #DCFCE7;">
                <div style="font-size: 10px; color: #16A34A; font-weight: 700;">STOK</div>
                <div style="font-weight: 800; margin-top: 3px; color: #14532D; font-size: 13px;">{{ $product->stock }} pcs</div>
            </div>
            <div style="background: #F0FDF4; border-radius: 8px; padding: 12px; border: 1px solid #DCFCE7;">
                <div style="font-size: 10px; color: #16A34A; font-weight: 700;">STATUS</div>
                <div style="font-weight: 800; margin-top: 3px; text-transform: capitalize; color: #14532D; font-size: 13px;">{{ $product->status }}</div>
            </div>
        </div>

        <!-- KOTAK DESKRIPSI -->
        <div style="background: #F0FDF4; border-radius: 8px; padding: 16px; margin-top: 10px; border: 1px solid #DCFCE7;">
            <h3 style="font-size: 13px; font-weight: 800; color: #14532D; margin: 0 0 8px 0;">Deskripsi Produk</h3>
            <p style="margin: 0; line-height: 1.6; color: #365314; background: white; border-radius: 8px; padding: 12px; border: 1px solid #DCFCE7; font-size: 13px;">{{ $product->description }}</p>
        </div>

        <!-- BUTTON -->
        <div style="display: flex; gap: 10px; margin-top: 12px;">
            <a href="{{ route('products.index') }}" style="flex: 1; text-align: center; background: white; color: #166534; padding: 10px; border-radius: 8px; text-decoration: none; font-weight: 800; border: 1px solid #BBF7D0; font-size: 13px;">Kembali</a>
            <a href="{{ route('products.edit', $product->id) }}" style="flex: 1; text-align: center; background: #2e7d4f; color: white; padding: 10px; border-radius: 8px; text-decoration: none; font-weight: 800; font-size: 13px;">Edit Produk →</a>
        </div>

    </div>
</div>
</x-app>