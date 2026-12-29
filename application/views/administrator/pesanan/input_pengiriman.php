<h3>Pengiriman Pesanan #<?= $o['id_pesanan'] ?></h3>
<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?= form_open('administrator/kirim/'.$o['id_pesanan']) ?>
  <label>Tanggal kirim</label>
  <input type="date" name="tanggal_kirim" class="form-control mb-2" value="<?= set_value('tanggal_kirim', $o['tanggal_kirim'] ?? date('Y-m-d')) ?>">
  <label>Ekspedisi</label>
  <input name="ekspedisi" class="form-control mb-2" value="<?= set_value('ekspedisi', $o['ekspedisi'] ?? '') ?>">
  <label>No. resi</label>
  <input name="no_resi" class="form-control mb-3" value="<?= set_value('no_resi', $o['no_resi'] ?? '') ?>">
  <button class="btn btn-primary">Simpan</button>
<?= form_close() ?>