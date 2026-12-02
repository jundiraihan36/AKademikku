<?php
if (!defined("AKADEMIKKU_APP")) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/partials.php";
pageHeader("Terjadi Kesalahan");
?>
<section class="panel error-page">
    <span class="stat-icon amber"><?= icon("alert") ?></span>
    <p class="eyebrow">PERMINTAAN TIDAK DAPAT DIPROSES</p>
    <h1>Terjadi kesalahan</h1>
    <p class="muted">Data belum dapat diproses. Silakan coba kembali beberapa saat lagi.</p>
    <a class="button primary" href="index.php">Kembali ke Dashboard</a>
</section>
<?php pageFooter(); ?>
