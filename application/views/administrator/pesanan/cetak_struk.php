<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struk #<?= (int) $o['id_pesanan'] ?></title>
<style>
  body{margin:0;padding:24px;background:#eee;color:#000;font:13px/1.5 'Courier New',monospace}
  .struk{width:80mm;box-sizing:border-box;margin:auto;background:#fff;padding:6mm 5mm}
  .tengah{text-align:center}
  h1{font-size:18px;margin:0}
  hr{border:0;border-top:1px dashed #000;margin:8px 0}
  .baris{display:flex;justify-content:space-between;gap:8px}
  .total{font-size:16px;font-weight:bold}
  button{display:block;margin:16px auto;padding:8px 28px;cursor:pointer}
  @media print{body{background:#fff;padding:0}button{display:none}@page{margin:0}}
</style>
</head>
<body>
<div class="struk">
  <div class="tengah">
    <h1>SEERNAAM HIJABI</h1>
    Jilbab &amp; Aksesori Hijab<br>Pangkalpinang
  </div>
  <hr>
  <div class="baris"><span>No. Pesanan</span><span>#<?= (int) $o['id_pesanan'] ?></span></div>
  <div class="baris"><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($o['tanggal_pesanan'])) ?></span></div>
  <div class="baris"><span>Pelanggan</span><span><?= html_escape($o['nama_pelanggan']) ?></span></div>
  <hr>
  <?php $qty = 0; foreach ($items as $i): $qty += $i['jumlah']; ?>
    <div><?= html_escape($i['nama']) ?></div>
    <div class="baris">
      <span><?= (int) $i['jumlah'] ?> x <?= number_format($i['harga'], 0, ',', '.') ?></span>
      <span><?= number_format($i['harga'] * $i['jumlah'], 0, ',', '.') ?></span>
    </div>
  <?php endforeach; ?>
  <hr>
  <div class="baris"><span>Jumlah barang</span><span><?= (int) $qty ?></span></div>
  <div class="baris total"><span>TOTAL</span><span>Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></span></div>
  <div class="baris"><span>Status</span><span><?= $o['status'] === 'Bayar' ? 'LUNAS' : 'BELUM DIBAYAR' ?></span></div>
  <?php if (!empty($o['no_resi'])): ?>
    <hr>
    <div class="baris"><span>Ekspedisi</span><span><?= html_escape($o['ekspedisi']) ?></span></div>
    <div class="baris"><span>No. Resi</span><span><?= html_escape($o['no_resi']) ?></span></div>
  <?php endif; ?>
  <hr>
  <div class="tengah">Terima kasih sudah belanja<br>di Seernaam Hijabi</div>
</div>
<button onclick="window.print()">Cetak</button>
</body>
</html>