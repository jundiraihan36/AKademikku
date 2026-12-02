<?php
class MataKuliah {
    const PROGRAM_STUDI = [
        "D3 Komputerisasi Akuntansi",
        "S1 Sistem Informasi",
        "S1 Rekayasa Perangkat Lunak"
    ];

    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function getPrograms() {
        $stmt = $this->db->query(
            "SELECT DISTINCT ProgramStudi FROM mata_kuliah ORDER BY ProgramStudi"
        );
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getLatestCourses($limit = 5) {
        $stmt = $this->db->prepare(
            "SELECT IdMataKuliah, KodeMataKuliah, NamaMataKuliah,
                    ProgramStudi, Semester, Status
             FROM mata_kuliah
             ORDER BY IdMataKuliah DESC
             LIMIT :limit"
        );
        $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStatistics() {
        $totals = $this->db->query(
            "SELECT COUNT(*) AS total,
                    SUM(Status = 'Aktif') AS active,
                    SUM(Status = 'Tidak Aktif') AS inactive,
                    COUNT(DISTINCT ProgramStudi) AS programs
             FROM mata_kuliah"
        )->fetch();

        $semesterRows = $this->db->query(
            "SELECT Semester, COUNT(*) AS total
             FROM mata_kuliah
             GROUP BY Semester
             ORDER BY Semester"
        )->fetchAll();

        $semesters = array_fill(1, 8, 0);
        foreach ($semesterRows as $row) {
            $semester = (int)$row["Semester"];
            if ($semester >= 1 && $semester <= 8) {
                $semesters[$semester] = (int)$row["total"];
            }
        }

        return [
            "total" => (int)$totals["total"],
            "active" => (int)$totals["active"],
            "inactive" => (int)$totals["inactive"],
            "programs" => (int)$totals["programs"],
            "semesters" => $semesters
        ];
    }

    public function countFiltered($filters) {
        list($where, $parameters) = $this->buildFilter($filters);
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM mata_kuliah" . $where
        );
        $stmt->execute($parameters);
        return (int)$stmt->fetchColumn();
    }

    public function findFiltered($filters, $sort, $direction, $limit = null, $offset = 0) {
        $sortColumns = [
            "kode" => "KodeMataKuliah",
            "nama" => "NamaMataKuliah",
            "semester" => "Semester"
        ];
        $sortColumn = isset($sortColumns[$sort]) ? $sortColumns[$sort] : "KodeMataKuliah";
        $sortDirection = strtoupper($direction) === "DESC" ? "DESC" : "ASC";
        list($where, $parameters) = $this->buildFilter($filters);

        $sql = "SELECT * FROM mata_kuliah" . $where .
            " ORDER BY " . $sortColumn . " " . $sortDirection .
            ", IdMataKuliah DESC";
        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($parameters as $name => $value) {
            $stmt->bindValue($name, $value);
        }
        if ($limit !== null) {
            $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(":offset", (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM mata_kuliah WHERE IdMataKuliah = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO mata_kuliah
            (KodeMataKuliah, NamaMataKuliah, ProgramStudi, Semester, SKS, Status)
            VALUES (:kode, :nama, :prodi, :semester, :sks, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":kode" => $data["kode"],
            ":nama" => $data["nama"],
            ":prodi" => $data["prodi"],
            ":semester" => $data["semester"],
            ":sks" => $data["sks"],
            ":status" => $data["status"]
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE mata_kuliah SET
            KodeMataKuliah = :kode,
            NamaMataKuliah = :nama,
            ProgramStudi = :prodi,
            Semester = :semester,
            SKS = :sks,
            Status = :status
            WHERE IdMataKuliah = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":kode" => $data["kode"],
            ":nama" => $data["nama"],
            ":prodi" => $data["prodi"],
            ":semester" => $data["semester"],
            ":sks" => $data["sks"],
            ":status" => $data["status"]
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM mata_kuliah WHERE IdMataKuliah = ?"
        );
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    private function buildFilter($filters) {
        $conditions = [];
        $parameters = [];

        if ($filters["search"] !== "") {
            $conditions[] = "(KodeMataKuliah LIKE :search_code ESCAPE '!' OR NamaMataKuliah LIKE :search_name ESCAPE '!')";
            $searchText = str_replace(
                ["!", "%", "_"],
                ["!!", "!%", "!_"],
                $filters["search"]
            );
            $search = "%" . $searchText . "%";
            $parameters[":search_code"] = $search;
            $parameters[":search_name"] = $search;
        }
        if ($filters["program"] !== "") {
            $conditions[] = "ProgramStudi = :program";
            $parameters[":program"] = $filters["program"];
        }
        if ($filters["semester"] !== "") {
            $conditions[] = "Semester = :semester";
            $parameters[":semester"] = (int)$filters["semester"];
        }
        if ($filters["status"] !== "") {
            $conditions[] = "Status = :status";
            $parameters[":status"] = $filters["status"];
        }

        return [
            $conditions ? " WHERE " . implode(" AND ", $conditions) : "",
            $parameters
        ];
    }
}
