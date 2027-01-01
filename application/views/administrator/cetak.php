<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title><?= $judul ?></title>
<style>body{font-family:sans-serif;max-width:600px;margin:20px auto} table{width:100%;border-collapse:collapse} td,th{border:1px solid #999;padding:6px} @media print{button{display:none}}</style></head>
<body>
  <h2>Seernaam Hijabi</h2>
  <h3><?= $judul ?> #<?= $o['id_pesanan'] ?></h3>
  <p><?= html_escape($o['nama_pelanggan'].' - '.$o['telp_pelanggan']) ?><br>
     <?= html_escape($o['alamat'].', '.$o['kota'].' '.$o['kode_pos']) ?></p>
  <?php if ($judul === 'Surat Jalan'): ?>
    <p><?= html_escape($o['ekspedisi'].' | Resi: '.$o['no_resi'].' | '.$o['tanggal_kirim']) ?></p>
  <?php endif; ?>
  <table><tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
    <?php foreach ($items as $i): ?>
      <tr><td><?= html_escape($i['nama']) ?></td><td><?= (int) $i['jumlah'] ?></td>
      <td>Rp <?= number_format($i['harga'] * $i['jumlah'], 0, ',', '.') ?></td></tr>
    <?php endforeach; ?>
  </table>
  <h3>Total: Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></h3>
  <button onclick="window.print()">Cetak</button>
</body></html>