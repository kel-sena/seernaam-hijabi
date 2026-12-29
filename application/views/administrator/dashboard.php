<h3>Dashboard</h3>
<div class="row">
  <?php foreach (array('Produk'=>$produk, 'Pelanggan'=>$pelanggan, 'Pesanan'=>$pesanan) as $label => $n): ?>
    <div class="col-md-4"><div class="small-box bg-info"><div class="inner">
      <h3><?= $n ?></h3><p><?= $label ?></p>
    </div></div></div>
  <?php endforeach; ?>
</div>