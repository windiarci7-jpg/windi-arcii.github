<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">

<div class="card shadow" style="width: 14rem;">
  <div class="form-control border border-success">
    <h5 class="text-center mb-3 text-success">Tambah Produk</h5>
  </div>

  <div class="card-body">
    <form>
      <div class="mb-3">
        <label class="form-label text-success" >Nama Produk</label>
        <input type="text" class="form-control border border-success" placeholder="Masukkan nama produk">
      </div>

      <div class="mb-3">
        <label class="form-label text-success">Harga</label>
        <input type="number" class="form-control border border-success" placeholder="Masukkan harga">
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success" >Simpan</button>
        <a href="index.php" class="btn btn-success">Kembali</a>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
