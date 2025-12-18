<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">

<div class="card shadow" style="width: 380px;">
  <div class="form-control border border-success card-header  text-success text-center">
    <h5 class="mb-0">Edit Produk</h5>
  </div>

  <div class="card-body">
    <form>
      <!-- biasanya id dikirim lewat GET -->
      <input type="hidden" name="id" value="1">

      <div class="mb-3">
        <label class="form-control border border-success card-header  text-success">Nama Produk</label>
        <input type="text" class="form-control" value="">
      </div>

      <div class="mb-3">
        <label class="form-control border border-success card-header  text-success ">Harga</label>
        <input type="number" class="form-control" value="-">
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
