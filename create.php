<?php
if (!defined("AKADEMIKKU_APP")) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/partials.php";
pageHeader("Tambah Mata Kuliah");
?>
<div class="form-page">
    <a class="back" href="index.php">&larr; Kembali ke daftar</a>
    <section class="panel form-panel">
        <p class="eyebrow">DATA AKADEMIK</p><h1>Tambah Mata Kuliah</h1>
        <p class="muted">Lengkapi informasi mata kuliah di bawah ini.</p>
        <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
        <form class="dirty-form" method="POST" action="index.php?action=create">
            <?= csrfField() ?>
            <?php formFields($mk); ?>
            <p class="required-hint"><span class="required-mark">*</span> Wajib diisi</p>
            <div class="form-actions"><a class="button secondary" href="index.php">Batal</a>
                <button class="button primary" type="submit"><?= icon("check") ?> Simpan Data</button></div>
        </form>
    </section>
</div>
<?php pageFooter(); ?>
