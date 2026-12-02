<?php
if (!defined("AKADEMIKKU_APP")) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/partials.php";
pageHeader("Detail Mata Kuliah", $flash ?? null);
?>
<div class="form-page detail-page">
    <a class="back" href="index.php">&larr; Kembali ke daftar</a>
    <section class="panel detail-panel">
        <div class="detail-title">
            <span class="detail-icon"><?= icon("book") ?></span>
            <div><p class="eyebrow">INFORMASI AKADEMIK</p><h1><?= e($mk["NamaMataKuliah"]) ?></h1><span class="code-chip"><?= e($mk["KodeMataKuliah"]) ?></span></div>
            <span class="badge <?= $mk["Status"] === "Aktif" ? "green" : "red" ?>"><span></span><?= e($mk["Status"]) ?></span>
        </div>
        <div class="detail-grid">
            <div><span>Program Studi</span><strong><?= e($mk["ProgramStudi"]) ?></strong></div>
            <div><span>Semester</span><strong>Semester <?= e($mk["Semester"]) ?></strong></div>
            <div><span>Jumlah SKS</span><strong><?= e($mk["SKS"]) ?> SKS</strong></div>
            <div><span>Kode Mata Kuliah</span><strong><?= e($mk["KodeMataKuliah"]) ?></strong></div>
            <div><span>ID Data</span><strong>#<?= e($mk["IdMataKuliah"]) ?></strong></div>
            <div><span>Status Perkuliahan</span><strong><?= e($mk["Status"]) ?></strong></div>
        </div>
        <div class="form-actions"><a class="button secondary" href="index.php">Kembali</a><a class="button primary" href="index.php?action=edit&id=<?= e($mk["IdMataKuliah"]) ?>"><?= icon("edit") ?> Edit Mata Kuliah</a></div>
    </section>
</div>
<?php pageFooter(); ?>
