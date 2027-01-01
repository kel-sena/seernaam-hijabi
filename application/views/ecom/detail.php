<div class="row g-4">
  <div class="col-md-5">
    <?php if ($p['gambar']): ?>
      <img class="img-fluid rounded" src="<?= base_url('uploads/'.rawurlencode($p['gambar'])) ?>" alt="<?= html_escape($p['nama']) ?>">
    <?php else: ?>
      <div class="foto rounded"></div>
    <?php endif; ?>
  </div>
  <div class="col-md-7">
    <span class="badge text-bg-secondary"><?= html_escape($p['nama_kategori']) ?></span>
    <h1 class="h3 mt-2"><?= html_escape($p['nama']) ?></h1>
    <p class="harga h4">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
    <p><?= html_escape($p['deskripsi']) ?></p>
    <p>Stok: <?= (int) $p['stok'] ?></p>
  
     <?= form_open('keranjang/tambah/'.$p['id_produk'], array('class' => 'd-flex gap-2')) ?>
     <?php if (!empty($p['warna'])): ?>
  <select name="warna" class="form-select" style="width:160px" required>
    <option value="">Pilih warna</option>
    <?php foreach (explode(',', $p['warna']) as $w): ?>
      <option value="<?= html_escape(trim($w)) ?>"><?= html_escape(trim($w)) ?></option>
    <?php endforeach; ?>
  </select>
<?php endif; ?>
  <input type="number" name="jumlah" value="1" min="1" max="<?= (int) $p['stok'] ?>" class="form-control" style="width:90px">
  <button class="btn btn-toko" <?= $p['stok'] < 1 ? 'disabled' : '' ?>>Tambah ke Keranjang</button>
<?= form_close() ?>
  </div>
</div>