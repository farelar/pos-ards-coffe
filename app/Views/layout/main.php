<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<div class="main-wrapper">
    <?= $this->include('layout/topbar') ?>

    <main class="container-fluid p-4">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('layout/footer') ?>
</div>