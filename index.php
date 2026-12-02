<?php
define("AKADEMIKKU_APP", true);
session_start();
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/models/MataKuliah.php";
require_once __DIR__ . "/controllers/MataKuliahController.php";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    $model = new MataKuliah($pdo);
    $controller = new MataKuliahController($model);

    $action = isset($_GET["action"]) && is_string($_GET["action"])
        ? $_GET["action"]
        : "index";
    switch ($action) {
        case "create":
            $controller->create();
            break;
        case "edit":
            $controller->edit();
            break;
        case "detail":
            $controller->detail();
            break;
        case "export":
            $controller->export();
            break;
        case "delete":
            $controller->delete();
            break;
        default:
            $controller->index();
            break;
    }
} catch (Throwable $e) {
    error_log("AkademikKu request failed: " . $e->getMessage());
    http_response_code(500);
    require __DIR__ . "/views/error.php";
}
