<!DOCTYPE html>
<html>
<head>
    <title>Create Category - Data UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #d6e9de; }
        .header-green {
            background-color: #0e6d4b;
            padding: 35px 0 50px 0;
            color: white;
        }
        .card-custom {
            border-radius: 12px;
            border: none;
            margin-top: -25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn-orange { background-color: #fd9a00; color: black; font-weight: 600; }
        .btn-orange:hover { background-color: #e68a00; }
        .form-control { border-radius: 8px; }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container">
    <span class="fw-bold">UMKM</span>
    <div>
      <a href="/store" class="text-decoration-none text-dark me-3">Store</a>
      <a href="/category" class="text-decoration-none text-dark me-3">Category</a>
      <a href="/product" class="text-decoration-none text-dark">Product</a>
    </div>
  </div>
</nav>

<div class="header-green text-center">
    <h3 class="fw-bold">Create Category</h3>
    <small style="opacity: 0.8;">Data-Data UMKM - Makassar</small>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-custom">
                <div class="card-body p-4">
                    <h5 class="fw-bold" style="color:#0e6d4b;">✨ Tambah Category Baru</h5>
                    <p class="text-muted small mb-4">Lengkapi data category UMKM kamu di bawah ini</p>
                    
                    <form action="/category" method="POST">
                        @csrf
                        <div class="mb-3">
    <label>Nama Category</label>
    <input type="text" name="name" value="{{ old('name') }}" 
           class="form-control @error('name') is-invalid @enderror" 
           style="@error('name') border-color:red; @enderror"
           placeholder="Contoh: Kuliner">
    @error('name')
        <small style="color:#dc3545;">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" 
              class="form-control @error('description') is-invalid @enderror"
              style="@error('description') border-color:red; @enderror"
              placeholder="Deskripsi category...">{{ old('description') }}</textarea>
    @error('description')
        <small style="color:#dc3545;">{{ $message }}</small>
    @enderror
</div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="/category" class="btn btn-orange px-4">Back</a>
                            <button type="submit" class="btn btn-success px-4 fw-bold">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>