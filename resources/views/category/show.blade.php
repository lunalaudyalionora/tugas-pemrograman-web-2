<!DOCTYPE html>
<html>
<head>
    <title>Detail {{ $category->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body style="background:#e8f5e9; margin:0">

<div class="bg-success" style="padding:30px 25px; color:white; text-align:center; position:relative">
    <a href="/category" class="btn btn-sm rounded-pill text-white" style="background:rgba(255,255,255,0.25); font-size:11px; position:absolute; left:20px; top:38px">← Back</a>
    <div>
        <h4 class="fw-bold mb-0">Detail {{ $category->name }}</h4>
        <small style="opacity:0.9; font-size:11px"><i class="bi bi-geo-alt"></i> Data-Data UMKM - Makassar</small>
    </div>
</div>

{{-- CARD DI TENGAH --}}
<div style="display:flex; justify-content:center; margin-top:25px; padding:0 15px">
    <div class="card border-0 shadow-sm" style="border-radius:15px; overflow:hidden; width:100%; max-width:650px">
        <div class="bg-success" style="padding:16px 20px; color:white; display:flex; align-items:center; gap:15px">
            <div style="background:white; width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px">
                {{ $category->icon }}
            </div>
            <div>
                <span class="badge bg-light text-success" style="font-size:9px">{{ $category->slug }}</span>
                <div class="fw-bold" style="font-size:17px">{{ $category->name }}</div>
                <small style="opacity:0.9; font-size:11px">ID: #{{ $category->id }} • Kategori UMKM</small>
            </div>
        </div>
        <div class="p-4 bg-white">
            <h6 style="font-size:13px"><i class="bi bi-info-circle"></i> Informasi Kategori</h6>
            <div style="font-size:13px; margin-top:18px">
                <div class="row mb-2"><div class="col-4 text-muted">Nama Kategori</div><div class="col-8 fw-bold">: {{ $category->name }}</div></div>
                <div class="row mb-2"><div class="col-4 text-muted">Slug / URL</div><div class="col-8 fw-bold">: {{ $category->slug }}</div></div>
                <div class="row mb-2"><div class="col-4 text-muted">Icon</div><div class="col-8 fw-bold">: {{ $category->icon }}</div></div>
                <div class="row mb-2"><div class="col-4 text-muted">Status</div><div class="col-8">: <span class="badge bg-success" style="font-size:10px">Aktif</span> <span class="badge bg-light text-dark border" style="font-size:10px">Verified</span></div></div>
            </div>
            <div class="p-3 mt-4" style="background:#e8f5e9; border-radius:10px; border-left:4px solid #198754">
                <small class="text-muted" style="font-size:11px">Description:</small>
                <p class="mb-1 mt-1 fw-bold" style="font-size:13px">{{ $category->description }}</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>