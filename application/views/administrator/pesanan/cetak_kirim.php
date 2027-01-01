<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Surat Jalan #<?= (int) $o['id_pesanan'] ?></title>
<style>
  body{margin:0;padding:24px;background:#eee;color:#111;font:14px/1.5 Arial,sans-serif}
  .surat{max-width:190mm;box-sizing:border-box;margin:auto;background:#fff;padding:14mm}
  .kop{display:flex;justify-content:space-between;align-items:flex-end;border-bottom:3px solid #111;padding-bottom:10px}
  h1{margin:0;font-size:24px} h2{margin:0;font-size:18px;text-align:right}
  .info{display:flex;gap:24px;margin:20px 0}
  .info>div{flex:1;border:1px solid #999;padding:10px 14px}
  table{width:100%;border-collapse:collapse}
  th,td{border:1px solid #999;padding:8px 10px;text-align:left}
  th{background:#eee}
  .angka{width:70px;text-align:center}
  .ttd{display:flex;justify-content:space-between;text-align:center;margin-top:36px}
  .ttd div{width:30%}
  .ttd span{display:block;margin-top:70px;border-top:1px solid #111}
  button{display:block;margin:16px auto;padding:8px 28px;cursor:pointer}
  @media print{body{background:#fff;padding:0}.surat{padding:0}button{display:none}@page{size:A4;margin:15mm}}
</style>
</head>
<body>
<div class="surat">
  <div class="kop">
    <div><h1>SEERNAAM HIJABI</h1>Jilbab &amp; Aksesori Hijab, Pangkalpinang</div>
    <div><h2>SURAT JALAN</h2>No. #<?= (int) $o['id_pesanan'] ?></div>
  </div>

  <div class="info">
    <div>
      <b>Kepada</b><br>
      <?= html_escape($o['nama_pelanggan']) ?><br>
      <?= html_escape($o['telp_pelanggan']) ?><br>
      <?= html_escape($o['alamat']) ?><br>
      <?= html_escape($o['kota']) ?> <?= html_escape($o['kode_pos']) ?>
    </div>
    <div>
      <b>Pengiriman</b><br>
      Ekspedisi: <?= html_escape($o['ekspedisi']) ?><br>
      No. resi: <?= html_escape($o['no_resi']) ?><br>
      Tanggal kirim: <?= date('d/m/Y', strtotime($o['tanggal_kirim'])) ?>
    </div>
  </div>

  <table>
    <tr><th class="angka">No</th><th>Nama barang</th><th class="angka">Jumlah</th></tr>
    <?php $no = 1; $total = 0; foreach ($items as $i): $total += $i['jumlah']; ?>
      <tr>
        <td class="angka"><?= $no++ ?></td>
        <td><?= html_escape($i['nama']) ?></td>
        <td class="angka"><?= (int) $i['jumlah'] ?></td>
      </tr>
    <?php endforeach; ?>
    <tr><th colspan="2">Total barang</th><th class="angka"><?= (int) $total ?></th></tr>
  </table>

  <div class="ttd">
    <div>Pengirim<span>Seernaam Hijabi</span></div>
    <div>Kurir<span>&nbsp;</span></div>
    <div>Penerima<span><?= html_escape($o['nama_pelanggan']) ?></span></div>
  </div>
</div>
<button onclick="window.print()">Cetak</button>
</body>
</html>