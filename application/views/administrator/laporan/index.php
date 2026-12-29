<h3>Laporan Penjualan <?= $awal ?> s.d. <?= $akhir ?></h3>
<form method="get" class="form-inline mb-3 no-print">
  <input type="date" name="awal" value="<?= $awal ?>" class="form-control mr-2">
  <input type="date" name="akhir" value="<?= $akhir ?>" class="form-control mr-2">
  <button class="btn btn-primary mr-2">Tampilkan</button>
  <button type="button" class="btn btn-default" onclick="window.print()">Cetak</button>
</form>
<table class="table table-bordered bg-white">
  <tr><th>No. Pesanan</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th></tr>
  <?php $grand = 0; foreach ($list as $o): $grand += $o['total_pesanan']; ?>
    <tr><td>#<?= $o['id_pesanan'] ?></td><td><?= $o['tanggal_pesanan'] ?></td>
    <td><?= html_escape($o['nama_pelanggan']) ?></td><td>Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></td></tr>
  <?php endforeach; ?>
  <tr><th colspan="3">Grand Total</th><th>Rp <?= number_format($grand, 0, ',', '.') ?></th></tr>
</table>