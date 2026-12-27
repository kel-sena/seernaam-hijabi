<div class="hero rounded p-4 mb-4">
  <h1 class="h3"><?= html_escape($judul) ?></h1>
  <p class="mb-0">Hijab nyaman untuk pelajar, mahasiswi, pekerja, dan ibu muda.</p>
</div>
<?php if (!$produk): ?>
  <p>Produk<?= $cari !== '' ? ' "'.html_escape($cari).'"' : '' ?> tidak ditemukan.</p>
<?php endif; ?>
<div class="row g-3">
<?php foreach ($produk as $p): ?>
  <div class="col-6 col-md-4">
    <div class="card h-100">
      <?php if ($p['gambar']): ?>
        <img class="card-img-top foto" src="<?= base_url('uploads/'.rawurlencode($p['gambar'])) ?>" alt="<?= html_escape($p['nama']) ?>">
      <?php else: ?>
        <div class="foto"></div>
      <?php endif; ?>
      <div class="card-body">
        <h2 class="h6"><?= html_escape($p['nama']) ?></h2>
        <p class="harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
        <a class="btn btn-toko btn-sm" href="<?= site_url('produk/'.$p['id_produk']) ?>">Detail</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>