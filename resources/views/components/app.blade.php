<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Luna Laudya Lionora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
<body style="background: linear-gradient(135deg, #e8f5e9, #a5d6a7); min-height:100vh;">
    
{{-- page title --}}
<div class="bg-success py-5 text-center text-white">
  <h1 class="fw-bold">{{ $title }}</h1>
 <p class="text-white-50 small m-0 mt-1">Data-Data UMKM • Makassar</p>
</div>

{{-- main app --}}
<div class="container my-5">
    {{ $slot }}
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>