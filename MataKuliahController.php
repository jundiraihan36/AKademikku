<?php
class MataKuliahController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function index() {
        $filters = $this->getFilters();
        $section = $this->getQueryValue("section", "dashboard");
        if (!in_array($section, ["dashboard", "data", "active"], true)) {
            $section = "dashboard";
        }
        if ($section === "active") {
            $filters["status"] = "Aktif";
        }
        $sort = $this->getQueryValue("sort", "kode");
        if (!in_array($sort, ["kode", "nama", "semester"], true)) {
            $sort = "kode";
        }
        $direction = strtoupper($this->getQueryValue("direction", "ASC"));
        if (!in_array($direction, ["ASC", "DESC"], true)) {
            $direction = "ASC";
        }

        $perPage = 10;
        $totalRows = $this->model->countFiltered($filters);
        $totalPages = max(1, (int)ceil($totalRows / $perPage));
        $page = filter_var($this->getQueryValue("page", "1"), FILTER_VALIDATE_INT);
        $page = $page === false ? 1 : max(1, min($page, $totalPages));

        $mata_kuliah = $this->model->findFiltered(
            $filters,
            $sort,
            $direction,
            $perPage,
            ($page - 1) * $perPage
        );
        $statistics = $this->model->getStatistics();
        $programs = $this->model->getPrograms();
        $latestCourses = $this->model->getLatestCourses();
        $firstRow = $totalRows === 0 ? 0 : (($page - 1) * $perPage) + 1;
        $lastRow = min($page * $perPage, $totalRows);
        $flash = $this->takeFlash();
        require __DIR__ . "/../views/index.php";
    }

    public function create() {
        $error = "";
        $data = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $data = $this->ambilData();
            $error = $this->validasiCsrf()
                ? $this->validasi($data)
                : "Sesi formulir tidak valid. Muat ulang halaman, lalu coba lagi.";
            if ($error === "") {
                try {
                    $this->model->create($data);
                    $this->setFlash("success", "Mata kuliah berhasil ditambahkan.");
                    header("Location: index.php");
                    exit;
                } catch (PDOException $e) {
                    if ($e->getCode() !== "23000") {
                        throw $e;
                    }
                    $error = "Kode atau nama mata kuliah sudah digunakan.";
                }
            }
        }

        $mk = [
            "KodeMataKuliah" => $data["kode"] ?? "",
            "NamaMataKuliah" => $data["nama"] ?? "",
            "ProgramStudi" => $data["prodi"] ?? "",
            "Semester" => $data["semester_input"] ?? "",
            "SKS" => $data["sks_input"] ?? "",
            "Status" => $data["status"] ?? "Aktif"
        ];
        require __DIR__ . "/../views/create.php";
    }

    public function edit() {
        $id = filter_var($this->getQueryValue("id", ""), FILTER_VALIDATE_INT);
        $mk = $id ? $this->model->getById($id) : false;
        if (!$mk) {
            $this->setFlash("error", "Mata kuliah yang diminta tidak ditemukan.");
            header("Location: index.php");
            exit;
        }

        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $data = $this->ambilData();
            $error = $this->validasiCsrf()
                ? $this->validasi($data)
                : "Sesi formulir tidak valid. Muat ulang halaman, lalu coba lagi.";
            if ($error === "") {
                try {
                    $this->model->update($id, $data);
                    $this->setFlash("success", "Perubahan mata kuliah berhasil disimpan.");
                    header("Location: index.php");
                    exit;
                } catch (PDOException $e) {
                    if ($e->getCode() !== "23000") {
                        throw $e;
                    }
                    $error = "Kode atau nama mata kuliah sudah digunakan.";
                }
            }
            $mk = [
                "IdMataKuliah" => $id,
                "KodeMataKuliah" => $data["kode"],
                "NamaMataKuliah" => $data["nama"],
                "ProgramStudi" => $data["prodi"],
                "Semester" => $data["semester_input"],
                "SKS" => $data["sks_input"],
                "Status" => $data["status"]
            ];
        }
        require __DIR__ . "/../views/edit.php";
    }

    public function detail() {
        $id = filter_var($this->getQueryValue("id", ""), FILTER_VALIDATE_INT);
        $mk = $id ? $this->model->getById($id) : false;
        if (!$mk) {
            $this->setFlash("error", "Mata kuliah yang diminta tidak ditemukan.");
            header("Location: index.php");
            exit;
        }
        require __DIR__ . "/../views/detail.php";
    }

    public function export() {
        $filters = $this->getFilters();
        $sort = $this->getQueryValue("sort", "kode");
        if (!in_array($sort, ["kode", "nama", "semester"], true)) {
            $sort = "kode";
        }
        $direction = strtoupper($this->getQueryValue("direction", "ASC"));
        if (!in_array($direction, ["ASC", "DESC"], true)) {
            $direction = "ASC";
        }
        $rows = $this->model->findFiltered($filters, $sort, $direction);

        header("Content-Type: text/csv; charset=UTF-8");
        header("Content-Disposition: attachment; filename=\"akademikku-mata-kuliah-" . date("Y-m-d") . ".csv\"");
        $output = fopen("php://output", "w");
        if ($output === false) {
            throw new RuntimeException("Unable to open CSV output stream.");
        }

        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, [
            "Kode Mata Kuliah",
            "Nama Mata Kuliah",
            "Program Studi",
            "Semester",
            "SKS",
            "Status"
        ], ";");

        foreach ($rows as $row) {
            fputcsv($output, [
                $this->protectCsvValue($row["KodeMataKuliah"]),
                $this->protectCsvValue($row["NamaMataKuliah"]),
                $this->protectCsvValue($row["ProgramStudi"]),
                $this->protectCsvValue($row["Semester"]),
                $this->protectCsvValue($row["SKS"]),
                $this->protectCsvValue($row["Status"])
            ], ";");
        }
        fclose($output);
    }

    public function delete() {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Allow: POST", true, 405);
            exit;
        }
        if (!$this->validasiCsrf()) {
            $this->setFlash("error", "Sesi tidak valid. Muat ulang halaman, lalu coba lagi.");
            header("Location: index.php");
            exit;
        }

        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if (!$id || !$this->model->delete($id)) {
            $this->setFlash("error", "Mata kuliah tidak ditemukan atau sudah dihapus.");
        } else {
            $this->setFlash("success", "Mata kuliah berhasil dihapus.");
        }
        header("Location: index.php");
        exit;
    }

    private function getFilters() {
        $semester = $this->getQueryValue("semester", "");
        if ($semester !== "" && !preg_match("/^[1-8]$/", $semester)) {
            $semester = "";
        }
        $status = $this->getQueryValue("status", "");
        if (!in_array($status, ["", "Aktif", "Tidak Aktif"], true)) {
            $status = "";
        }

        $search = $this->getQueryValue("search", "");
        $program = $this->getQueryValue("program", "");
        if (function_exists("mb_substr")) {
            $search = mb_substr($search, 0, 100, "UTF-8");
            $program = mb_substr($program, 0, 50, "UTF-8");
        } else {
            $search = substr($search, 0, 100);
            $program = substr($program, 0, 50);
        }

        return [
            "search" => $search,
            "program" => $program,
            "semester" => $semester,
            "status" => $status
        ];
    }

    private function getQueryValue($key, $default) {
        return isset($_GET[$key]) && is_string($_GET[$key])
            ? trim($_GET[$key])
            : $default;
    }

    private function ambilData() {
        $postString = function ($key) {
            return isset($_POST[$key]) && is_string($_POST[$key])
                ? trim($_POST[$key])
                : "";
        };

        return [
            "kode" => $postString("kode"),
            "nama" => $postString("nama"),
            "prodi" => $postString("prodi"),
            "semester" => filter_var($postString("semester"), FILTER_VALIDATE_INT),
            "semester_input" => $postString("semester"),
            "sks" => filter_var($postString("sks"), FILTER_VALIDATE_INT),
            "sks_input" => $postString("sks"),
            "status" => $postString("status")
        ];
    }

    private function validasi($data) {
        $kodeLength = function_exists("mb_strlen")
            ? mb_strlen($data["kode"], "UTF-8")
            : strlen($data["kode"]);
        $namaLength = function_exists("mb_strlen")
            ? mb_strlen($data["nama"], "UTF-8")
            : strlen($data["nama"]);

        if ($data["kode"] === "" || $data["nama"] === "") {
            return "Kode dan nama mata kuliah wajib diisi.";
        }
        if ($kodeLength > 20 || $namaLength > 100) {
            return "Kode maksimal 20 karakter dan nama maksimal 100 karakter.";
        }
        if (!in_array($data["prodi"], MataKuliah::PROGRAM_STUDI, true)) {
            return "Pilih program studi yang tersedia.";
        }
        if ($data["semester"] === false || $data["semester"] < 1 || $data["semester"] > 8) {
            return "Semester harus berupa angka antara 1 dan 8.";
        }
        if ($data["sks"] === false || $data["sks"] < 1 || $data["sks"] > 6) {
            return "Jumlah SKS harus berupa angka antara 1 dan 6.";
        }
        if (!in_array($data["status"], ["Aktif", "Tidak Aktif"], true)) {
            return "Pilih status mata kuliah yang tersedia.";
        }
        return "";
    }

    private function validasiCsrf() {
        $sessionToken = $_SESSION["csrf_token"] ?? "";
        $formToken = $_POST["csrf_token"] ?? "";

        return is_string($sessionToken) && is_string($formToken) &&
            $sessionToken !== "" && hash_equals($sessionToken, $formToken);
    }

    private function setFlash($type, $message) {
        $_SESSION["flash"] = ["type" => $type, "message" => $message];
    }

    private function takeFlash() {
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);
        return $flash;
    }

    private function protectCsvValue($value) {
        $value = (string)$value;
        if (preg_match('/^[\x00-\x20]*[=+\-@]/', $value)) {
            return "'" . $value;
        }
        return $value;
    }
}
