<?php $this->extend($layout); ?>

<?php $this->section('title');
echo $pageTitle;
$this->endSection(); ?>

<?php $this->section('main'); ?>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row mb-2 mb-xl-3">
      <div class="col-auto d-none d-sm-block">
        <h1 class="h3 mb-3"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
      </div>
      <div class="col-auto ms-auto text-end mt-n1">
        <nav aria-label="breadcrumb">
          <?= $breadcrumb ?? ($breadCrumb ?? '') ?>
        </nav>
      </div>
    </div>

    <?php $widgets = $pluginWidgets ?? []; ?>
    <?php if ($widgets === []): ?>
      <p class="text-muted mb-0">No hay widgets de plugins en el inicio. Activa un plugin que publique <code>dashboard.widgets</code> o fija una nota interna.</p>
    <?php else: ?>
      <div class="row" id="erp-dashboard-widgets">
        <?php foreach ($widgets as $widget): ?>
          <div class="col-12 col-md-<?= (int) ($widget['col'] ?? 6) ?> mb-4">
            <div class="card h-100">
              <div class="card-header">
                <?php if (! empty($widget['icon'])): ?>
                  <i class="fas fa-fw <?= esc($widget['icon'], 'attr') ?> me-1"></i>
                <?php endif; ?>
                <?= esc($widget['title'] ?? '') ?>
              </div>
              <div class="card-body">
                <?= $widget['html'] ?? '' ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php $this->endSection(); ?>
