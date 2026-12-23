<style>
.product-img { width: 60px; height: auto; }
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>
    <div class="card mb-4">
        <!-- Header card: nomor pesanan & tanggal -->
        <div class="card-header bg-light d-flex justify-content-between align-items-start">
            <div>
                <strong>Pesanan #<?= $order['id_pesanan'] ?></strong><br>
                <small class="text-muted">
                    Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                </small>
            </div>
            <span class="badge bg-primary"><?= count($order['produk']) ?> jenis produk</span>
        </div>

        <!-- Daftar produk dalam pesanan ini -->
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order['produk'] as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if ($item['gambar']): ?>
                                <img src="<?= $item['gambar'] ?>"
                                     alt="<?= htmlspecialchars($item['nama_produk']) ?>"
                                     class="me-3 product-img">
                                <?php endif; ?>
                                <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                            </div>
                        </td>
                        <td>Rp <?= number_format($item['harga'] ?? 0, 0, ',', '.') ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td>Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer card: total per pesanan -->
                <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <?php if (isset($order['status_pembayaran']) &&
                        $order['status_pembayaran'] === 'Bayar'): ?>
                    <?php if (!empty($order['pengiriman'])): ?>
                        <small class="text-muted">Pengiriman:</small><br>
                        <span class="badge bg-info">
                            <?= htmlspecialchars($order['pengiriman']['ekspedisi'] ?? '-') ?> - <?= htmlspecialchars($order['pengiriman']['no_resi'] ?? '-') ?>
                        </span>
                        <small class="text-muted">(<?= htmlspecialchars($order['pengiriman']['tanggal_kirim'] ?? '-') ?>)</small>
                    <?php else : ?>
                        <small class="text-muted">Sudah bayar, menunggu pengiriman.</small>
                    <?php endif ?>
                <?php else : ?>
                    <small class="text-muted">Status kirim muncul setelah bayar.</small>
                <?php endif ?>
            </div>
            <div>
                <?php if (isset($order['status_pembayaran']) &&
                        $order['status_pembayaran'] === 'Bayar'): ?>
                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                        <i class="fas fa-check-circle"></i>
                        Sudah dibayar
                    </button>
                <?php else : ?>
                    <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>"
                       class="btn btn-success btn-sm">
                        <i class="fas fa-money-bill-wave"></i>
                        Bayar Pesanan
                    </a>
                <?php endif ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>