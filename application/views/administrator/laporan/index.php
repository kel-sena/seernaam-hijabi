<?php
$grand = 0;
foreach ($list as $o) $grand += $o['total_pesanan'];
?>
<style>
  .lap{background:#fff;color:#111;max-width:900px;padding:32px;font-family:Arial,sans-serif}
  .lap h2,.lap h4{font-family:Arial,sans-serif;font-weight:bold;margin:0}
  .kop{text-align:center;border-bottom:4px double #111;padding-bottom:10px;margin-bottom:18px}
  .ringkas{display:flex;gap:12px;margin:16px 0}
  .ringkas div{flex:1;border:1px solid #111;padding:8px 12px}
  .ringkas b{display:block;font-size:20px}
  .lap table{width:100%;border-collapse:collapse}
  .lap th,.lap td{border:1px solid #111;padding:7px 10px}
  .lap th{background:#e9e9e9;text-align:center}
  .kanan{text-align:right}
  .ttd{width:220px;margin:32px 0 0 auto;text-align:center}
  .ttd span{display:block;margin-top:70px;border-top:1px solid #111}
  @media print{
    .lap{padding:0;max-width:none}
    .content-wrapper{margin:0!important;padding:0!important}
    .main-sidebar,.main-header{display:none!important}
    .lap th{-webkit-print-color-adjust:exact;print-color-adjust:exact}
    @page{size:A4;margin:15mm}
  }
</style>

<form method="get" action="<?= site_url('administrator/laporan') ?>" class="form-inline mb-3 no-print">
  <label class="mr-2">Dari</label>
  <input type="date" name="awal" value="<?= html_escape($awal) ?>" class="form-control mr-3">
  <label class="mr-2">Sampai</label>
  <input type="date" name="akhir" value="<?= html_escape($akhir) ?>" class="form-control mr-3">
  <button class="btn btn-primary mr-2">Tampilkan</button>
  <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
</form>

<div class="lap">
  <div class="kop">
    <h2>SEERNAAM HIJABI</h2>
    Penjualan Jilbab dan Aksesori Hijab<br>Pangkalpinang, Kepulauan Bangka Belitung
  </div>

  <div class="text-center">
    <h4>LAPORAN PENJUALAN</h4>
    Periode <?= date('d/m/Y', strtotime($awal)) ?> s.d. <?= date('d/m/Y', strtotime($akhir)) ?>
  </div>

  <div class="ringkas">
    <div>Jumlah pesanan<b><?= count($list) ?></b></div>
    <div>Total penjualan<b>Rp <?= number_format($grand, 0, ',', '.') ?></b></div>
  </div>

  <table>
    <tr><th>No</th><th>No. Pesanan</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th></tr>
    <?php $no = 1; foreach ($list as $o): ?>
      <tr>
        <td class="text-center"><?= $no++ ?></td>
        <td class="text-center">#<?= (int) $o['id_pesanan'] ?></td>
        <td class="text-center"><?= date('d/m/Y', strtotime($o['tanggal_pesanan'])) ?></td>
        <td><?= html_escape($o['nama_pelanggan']) ?></td>
        <td class="kanan">Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$list): ?>
      <tr><td colspan="5" class="text-center">Tidak ada penjualan pada periode ini.</td></tr>
    <?php endif; ?>
    <tr><th colspan="4">GRAND TOTAL</th><th class="kanan">Rp <?= number_format($grand, 0, ',', '.') ?></th></tr>
  </table>

  <div class="ttd">
    Pangkalpinang, <?= date('d/m/Y') ?><br>Admin
    <span>Seernaam Hijabi</span>
  </div>
</div>