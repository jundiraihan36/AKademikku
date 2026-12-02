<?php
if (!defined("AKADEMIKKU_APP")) {
    http_response_code(404);
    exit;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function icon($name) {
    $icons = [
        "grid" => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',
        "book" => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22z"/><path d="M4 5.5v14A2.5 2.5 0 0 1 6.5 17H20"/>',
        "plus" => '<path d="M12 5v14M5 12h14"/>',
        "search" => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        "download" => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5M12 15V3"/>',
        "eye" => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        "edit" => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>',
        "trash" => '<path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/>',
        "filter" => '<path d="M4 7h16M7 12h10m-7 5h4"/><circle cx="8" cy="7" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="11" cy="17" r="1"/>',
        "check" => '<path d="m5 12 4 4L19 6"/>',
        "alert" => '<path d="M12 3 2.8 19h18.4L12 3Z"/><path d="M12 9v4m0 3h.01"/>',
        "list" => '<path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/>',
        "activity" => '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
        "menu" => '<path d="M4 6h16M4 12h16M4 18h16"/>'
    ];
    $body = isset($icons[$name]) ? $icons[$name] : $icons["grid"];
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

function csrfField() {
    echo '<input type="hidden" name="csrf_token" value="' .
        e($_SESSION["csrf_token"] ?? "") . '">';
}

function pageHeader($title, $flash = null) {
    $action = isset($_GET["action"]) && is_string($_GET["action"])
        ? $_GET["action"]
        : "index";
    $section = isset($_GET["section"]) && is_string($_GET["section"])
        ? $_GET["section"]
        : "dashboard";
    $dashboardActive = in_array($action, ["index", "detail"], true) &&
        $section === "dashboard";
    $dataActive = $action === "index" && $section === "data";
    $activeCourses = $section === "active";
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="theme-color" content="#10233f">';
    echo '<title>' . e($title) . ' - AkademikKu</title>';
    echo '<link rel="stylesheet" href="assets/style.css">';
    echo '<script src="assets/app.js" defer></script></head><body>';
    echo '<div class="app-shell"><aside class="sidebar">';
    echo '<a class="brand" href="index.php"><span class="brand-mark">' . icon("book") . '</span><span class="brand-copy">Akademik<span class="brand-accent">Ku</span><small>SISTEM AKADEMIK</small></span></a>';
    echo '<p class="nav-label">RUANG KERJA</p><nav class="side-nav">';
    echo '<a class="nav-link ' . ($dashboardActive ? "active" : "") . '" href="index.php" title="Dashboard">' . icon("grid") . '<span>Dashboard</span></a>';
    echo '<a class="nav-link ' . ($dataActive ? "active" : "") . '" href="index.php?section=data#data" title="Data Mata Kuliah">' . icon("list") . '<span>Data Mata Kuliah</span></a>';
    echo '<a class="nav-link ' . ($action === "create" ? "active" : "") . '" href="index.php?action=create">' . icon("plus") . '<span>Tambah Mata Kuliah</span></a>';
    echo '<p class="nav-label nav-label-secondary">PENGELOLAAN</p>';
    echo '<a class="nav-link ' . ($activeCourses ? "active" : "") . '" href="index.php?section=active&status=Aktif#data" title="Mata Kuliah Aktif">' . icon("activity") . '<span>Mata Kuliah Aktif</span></a>';
    echo '</nav><div class="sidebar-bottom"><span class="sidebar-status"></span><span>AkademikKu <strong>v1.0</strong><small>PHP Native · PDO</small></span></div></aside>';
    echo '<div class="main-shell"><header class="topbar"><button class="sidebar-toggle" type="button" aria-label="Ciutkan navigasi" aria-expanded="true">' . icon("menu") . '</button><div class="topbar-title"><span>AkademikKu</span><span class="topbar-divider">/</span><span>' . e($title) . '</span></div><div class="user-chip"><span class="user-avatar">AK</span><span><strong>Administrator</strong><small>Pengelola akademik</small></span></div></header>';
    echo '<main class="container">';
    if ($flash && isset($flash["message"])) {
        $type = isset($flash["type"]) && $flash["type"] === "success" ? "success" : "error";
        echo '<div class="notice ' . $type . '" role="status">' .
            icon($type === "success" ? "check" : "alert") . '<span>' . e($flash["message"]) . '</span><button class="notice-close" type="button" aria-label="Tutup notifikasi">&times;</button></div>';
    }
}

function pageFooter() {
    echo '</main><footer class="footer">AkademikKu <span>&middot;</span> Sistem Informasi Akademik <span>&middot;</span> v1.0</footer></div></div></body></html>';
}

function formFields($mk) {
    $prodi = MataKuliah::PROGRAM_STUDI;
    ?>
    <div class="form-grid">
        <label>Kode Mata Kuliah <span class="required-mark">*</span>
            <input type="text" name="kode" maxlength="20" required
                   placeholder="Contoh: SI-0201" value="<?= e($mk["KodeMataKuliah"]) ?>">
            <small>Maksimal 20 karakter.</small>
        </label>
        <label>Nama Mata Kuliah <span class="required-mark">*</span>
            <input type="text" name="nama" maxlength="100" required
                   placeholder="Contoh: Pemrograman Web Dasar" value="<?= e($mk["NamaMataKuliah"]) ?>">
            <small>Maksimal 100 karakter.</small>
        </label>
        <label>Program Studi <span class="required-mark">*</span>
            <select name="prodi" required>
                <option value="">Pilih program studi</option>
                <?php foreach ($prodi as $p): ?>
                    <option value="<?= e($p) ?>" <?= $mk["ProgramStudi"] === $p ? "selected" : "" ?>>
                        <?= e($p) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Semester <span class="required-mark">*</span>
            <input type="number" name="semester" min="1" max="8" required
                   value="<?= e($mk["Semester"]) ?>">
            <small>Semester 1 sampai 8.</small>
        </label>
        <label>Jumlah SKS <span class="required-mark">*</span>
            <input type="number" name="sks" min="1" max="6" required
                   value="<?= e($mk["SKS"]) ?>">
            <small>Jumlah 1 sampai 6 SKS.</small>
        </label>
    </div>
    <fieldset>
        <legend>Status Mata Kuliah <span class="required-mark">*</span></legend>
        <label class="radio"><input type="radio" name="status" value="Aktif"
            <?= $mk["Status"] === "Aktif" ? "checked" : "" ?> required> Aktif</label>
        <label class="radio"><input type="radio" name="status" value="Tidak Aktif"
            <?= $mk["Status"] === "Tidak Aktif" ? "checked" : "" ?>> Tidak Aktif</label>
    </fieldset>
    <?php
}
