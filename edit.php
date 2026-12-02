<?php
if (!defined("AKADEMIKKU_APP")) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/partials.php";
pageHeader("Edit Mata Kuliah");
?>
<div class="form-page">
    <a class="back" href="index.php">&larr; Kembali ke daftar</a>
    <section class="panel form-panel">
        <p class="eyebrow">PEMBARUAN DATA</p><h1>Edit Mata Kuliah</h1>
        <p class="muted">Ubah informasi, lalu simpan perubahan.</p>
        <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
        <form class="dirty-form" method="POST" action="index.php?action=edit&id=<?= e($mk["IdMataKuliah"]) ?>">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= e($mk["IdMataKuliah"]) ?>">
            <?php formFields($mk); ?>
            <p class="required-hint"><span class="required-mark">*</span> Wajib diisi</p>
            <div class="form-actions"><a class="button secondary" href="index.php">Batal</a>
                <button class="button primary" type="submit"><?= icon("check") ?> Simpan Perubahan</button></div>
        </form>
    </section>
</div>
<?php pageFooter(); ?>
