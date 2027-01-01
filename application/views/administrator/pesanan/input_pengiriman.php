<h3>Pengiriman Pesanan #<?= $o['id_pesanan'] ?></h3>
<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?= form_open('administrator/kirim/'.$o['id_pesanan']) ?>
  <label>Tanggal kirim</label>
  <input type="date" name="tanggal_kirim" class="form-control mb-2" value="<?= set_value('tanggal_kirim', $o['tanggal_kirim'] ?? date('Y-m-d')) ?>">

  <label>Ekspedisi</label>
  <select name="ekspedisi" class="form-control mb-2" required>
    <option value="">-- Pilih ekspedisi --</option>
    <?php $terpilih = $this->input->post('ekspedisi') ?: ($o['ekspedisi'] ?? '');
    foreach ($ongkir as $k):
      if ($k['status'] !== 'Aktif') continue;
      $nama = $k['nama_ekspedisi'].' '.$k['jenis_layanan']; ?>
      <option value="<?= html_escape($nama) ?>" <?= $terpilih === $nama ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
    <?php endforeach; ?>
  </select>

  <label>No. resi</label>
  <input name="no_resi" class="form-control mb-3" placeholder="Salin dari kertas resi" value="<?= set_value('no_resi', $o['no_resi'] ?? '') ?>" required>

  <button class="btn btn-primary">Simpan</button>
<?= form_close() ?>