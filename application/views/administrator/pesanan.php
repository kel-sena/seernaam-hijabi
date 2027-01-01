<h3>Daftar Pesanan</h3>
<div class="table-responsive"><table class="table table-bordered bg-white">
  <tr><th>No</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($list as $o): ?>
  <tr>
    <td>#<?= $o['id_pesanan'] ?></td>
    <td><?= html_escape($o['nama_pelanggan']) ?></td>
    <td><?php foreach ($o['items'] as $i) echo html_escape($i['nama']).' x '.(int) $i['jumlah'].'<br>'; ?></td>
    <td>Rp <?= number_format($o['total_pesanan'], 0, ',', '.') ?></td>
    <td>
      <span class="badge badge-<?= $o['status'] === 'Bayar' ? 'success' : 'warning' ?>"><?= $o['status'] === 'Bayar' ? 'Bayar' : 'Belum Bayar' ?></span>
      <span class="badge badge-<?= $o['no_resi'] ? 'primary' : 'secondary' ?>"><?= $o['no_resi'] ? 'Dikirim' : 'Belum Dikirim' ?></span>
    </td>
    <td>
      <a class="btn btn-sm btn-default" href="<?= site_url('admin/struk/'.$o['id_pesanan']) ?>">Struk</a>
      <?php if ($o['status'] === 'Bayar'): ?>
        <a class="btn btn-sm btn-info" target="_blank" href="<?= base_url('uploads/bukti/'.$o['bukti_bayar']) ?>">Bukti</a>
        <a class="btn btn-sm btn-primary" href="<?= site_url('admin/kirim/'.$o['id_pesanan']) ?>">Kirim</a>
      <?php endif; ?>
      <?php if ($o['no_resi']): ?>
        <a class="btn btn-sm btn-default" href="<?= site_url('admin/surat/'.$o['id_pesanan']) ?>">Surat Jalan</a>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>