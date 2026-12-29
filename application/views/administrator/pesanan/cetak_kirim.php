<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Surat Jalan</title></head>
<body>
  <h2>Seernaam Hijabi</h2>
  <h3>Surat Jalan #<?= $o['id_pesanan'] ?></h3>
  <p><?= html_escape($o['nama_pelanggan'].' - '.$o['telp_pelanggan']) ?><br>
     <?= html_escape($o['alamat'].', '.$o['kota'].' '.$o['kode_pos']) ?></p>
  <p><?= html_escape($o['ekspedisi'].' | Resi: '.$o['no_resi'].' | '.$o['tanggal_kirim']) ?></p>
  <ul>
    <?php foreach ($items as $i): ?>
      <li><?= html_escape($i['nama']) ?> x <?= (int) $i['jumlah'] ?></li>
    <?php endforeach; ?>
  </ul>
  <button onclick="window.print()">Cetak</button>
</body></html>