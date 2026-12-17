<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container account-layout">
  <?= view('account/_nav') ?>
  <div>
    <h1 style="font-size:30px">Orders</h1>
    <p class="muted">Reorder any past order at today's prices in one click.</p>
    <?= view('account/_orders_table', ['orders' => $orders]) ?>
    <div class="pagination"><?= $pager->links() ?></div>
  </div>
</div>
<?= $this->endSection() ?>
