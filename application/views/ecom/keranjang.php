<h1 class="h3">Keranjang</h1>
<?php if (!$items): ?>
  <p>Keranjang masih kosong. <a href="<?= site_url() ?>">Belanja dulu</a></p>
<?php else: $total = 0; ?>
  <div class="table-responsive"><table class="table align-middle">
    <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
    <?php foreach ($items as $i): $sub = $i['harga'] * $i['jumlah']; $total += $sub; ?>
      <tr>
        <td><?= html_escape($i['nama']) ?></td>
        <td>Rp <?= number_format($i['harga'], 0, ',', '.') ?></td>
        <td>
          <?= form_open('keranjang/ubah/'.$i['pid_keranjang_produk'], array('class' => 'd-flex gap-1')) ?>
            <input type="number" name="jumlah" min="1" max="<?= (int) $i['stok'] ?>" value="<?= (int) $i['jumlah'] ?>" class="form-control" style="width:80px">
            <button class="btn btn-outline-secondary btn-sm">Ubah</button>
          <?= form_close() ?>
        </td>
        <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
        <td><?= form_open('keranjang/hapus/'.$i['id_keranjang_produks']) ?><button class="btn btn-danger btn-sm">Hapus</button><?= form_close() ?></td>
      </tr>
    <?php endforeach; ?>
  </table></div>
  <p class="harga h4">Total: Rp <?= number_format($total, 0, ',', '.') ?></p>
  <?= form_open('checkout') ?><button class="btn btn-toko">Checkout</button><?= form_close() ?>
<?php endif; ?>