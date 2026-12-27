<h1 class="h3">Pesanan #<?= $o['id_pesanan'] ?></h1>
<ul class="list-group mb-3">
  <?php foreach ($items as $i): ?>
    <li class="list-group-item"><?= html_escape($i['nama']) ?> x <?= (int) $i['jumlah'] ?>
      = Rp <?= number_format($i['harga'] * $i['jumlah'], 0, ',', '.') ?></li>
  <?php endforeach; ?>
</ul>
<p class="harga h4">Total: Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></p>
<?php if ($o['status'] === 'Bayar'): ?>
  <div class="alert alert-success">Sudah dibayar.</div>
<?php else: ?>
  <?= form_open_multipart('bayar/'.$o['id_pesanan']) ?>
    <label class="form-label">Bukti bayar (jpg, jpeg, png, pdf, maks. 2 MB)</label>
    <input type="file" name="bukti" class="form-control mb-2" required>
    <button class="btn btn-toko">Upload</button>
  <?= form_close() ?>
<?php endif; ?>