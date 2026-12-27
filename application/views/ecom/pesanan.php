<h1 class="h3">Pesanan Saya</h1>
<div class="table-responsive"><table class="table">
  <tr><th>No</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pengiriman</th><th></th></tr>
  <?php foreach ($pesanan as $o): ?>
    <tr>
      <td>#<?= $o['id_pesanan'] ?></td>
      <td><?= $o['tanggal_pesanan'] ?></td>
      <td>Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></td>
      <td><?= $o['status'] === 'Bayar' ? 'Bayar' : 'Menunggu Pembayaran' ?></td>
      <td>
        <?php if ($o['status'] === 'Bayar' && $o['no_resi']): ?>
          <?= html_escape($o['ekspedisi'].' / '.$o['no_resi'].' / '.$o['tanggal_kirim']) ?>
        <?php else: ?>-<?php endif; ?>
      </td>
      <td><a class="btn btn-toko btn-sm" href="<?= site_url('pesanan/'.$o['id_pesanan']) ?>">Detail</a></td>
    </tr>
  <?php endforeach; ?>
</table></div>