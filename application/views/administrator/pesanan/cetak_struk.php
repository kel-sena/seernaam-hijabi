<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Struk</title></head>
<body>
  <h2>Seernaam Hijabi</h2>
  <h3>Struk #<?= $o['id_pesanan'] ?></h3>
  <p><?= html_escape($o['nama_pelanggan']) ?> | <?= $o['tanggal_pesanan'] ?></p>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
    <?php foreach ($items as $i): ?>
      <tr><td><?= html_escape($i['nama']) ?></td><td><?= (int) $i['jumlah'] ?></td>
      <td>Rp <?= number_format($i['harga'] * $i['jumlah'], 0, ',', '.') ?></td></tr>
    <?php endforeach; ?>
  </table>
  <h3>Total: Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></h3>
  <button onclick="window.print()">Cetak</button>
</body></html>