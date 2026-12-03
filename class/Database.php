<?php
class Database
{
    protected mysqli $conn;

    // Whitelist tabel & kolom untuk mencegah SQL injection pada identifier
    private array $allowedTables = [
        'users'    => ['id', 'nama', 'email', 'created_at'],
        'kategori' => ['id', 'nama_kategori', 'keterangan', 'created_at'],
        'artikel'  => ['id', 'kategori_id', 'judul', 'status', 'tag', 'isi', 'created_at']
    ];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    public function query(string $sql): mysqli_result|bool
    {
        return $this->conn->query($sql);
    }

    private function validateTable(string $table): void
    {
        if (!array_key_exists($table, $this->allowedTables)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan: " . $table);
        }
    }

    private function validateColumns(string $table, array $columns): void
    {
        $this->validateTable($table);
        foreach ($columns as $col) {
            if (!in_array($col, $this->allowedTables[$table], true)) {
                throw new InvalidArgumentException("Kolom tidak valid: " . $col);
            }
        }
    }

    private function inferTypes(array $values): string
    {
        $types = "";
        foreach ($values as $v) {
            if (is_int($v)) {
                $types .= "i";
            } elseif (is_float($v)) {
                $types .= "d";
            } else {
                $types .= "s";
            }
        }
        return $types;
    }

    /** Membaca seluruh data dari tabel */
    public function getAll(string $table, string $orderBy = "id DESC"): array
    {
        $this->validateTable($table);
        // Validasi orderBy sederhana
        if (!preg_match('/^[a-zA-Z0-9_]+(\s+(ASC|DESC))?$/i', $orderBy)) {
            $orderBy = "id DESC";
        }
        $sql = "SELECT * FROM `{$table}` ORDER BY {$orderBy}";
        $res = $this->conn->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    /** Membaca satu baris berdasarkan ID menggunakan prepared statement */
    public function getById(string $table, int $id): ?array
    {
        $this->validateTable($table);
        $stmt = $this->conn->prepare("SELECT * FROM `{$table}` WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** Insert data dinamis menggunakan prepared statement */
    public function insert(string $table, array $data): bool
    {
        $columns = array_keys($data);
        $this->validateColumns($table, $columns);

        $colsSql = implode(", ", array_map(fn($c) => "`{$c}`", $columns));
        $placeholders = implode(", ", array_fill(0, count($columns), "?"));
        $sql = "INSERT INTO `{$table}` ({$colsSql}) VALUES ({$placeholders})";

        $stmt = $this->conn->prepare($sql);
        $values = array_values($data);
        $types = $this->inferTypes($values);
        $stmt->bind_param($types, ...$values);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** Update data dinamis berdasarkan ID menggunakan prepared statement */
    public function update(string $table, array $data, int $id): bool
    {
        $columns = array_keys($data);
        $this->validateColumns($table, $columns);

        $setSql = implode(", ", array_map(fn($c) => "`{$c}` = ?", $columns));
        $sql = "UPDATE `{$table}` SET {$setSql} WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $values = array_values($data);
        $values[] = $id;
        $types = $this->inferTypes($values);
        $stmt->bind_param($types, ...$values);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** Delete data berdasarkan ID menggunakan prepared statement */
    public function delete(string $table, int $id): int
    {
        $this->validateTable($table);
        $stmt = $this->conn->prepare("DELETE FROM `{$table}` WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    /* --- Method khusus sesuai Modul Praktikum 10 (Latihan 3 & Pengayaan C) --- */
    public function getAllUsers(): array
    {
        $result = $this->conn->query("SELECT id, nama, email, created_at FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser(string $nama, string $email): bool
    {
        return $this->insert('users', ['nama' => $nama, 'email' => $email]);
    }

    public function deleteUser(int $id): int
    {
        return $this->delete('users', $id);
    }

    public function getAllArtikel(): array
    {
        $sql = "SELECT a.id, a.judul, a.status, a.tag, a.isi, a.created_at, k.nama_kategori
                FROM artikel a
                LEFT JOIN kategori k ON a.kategori_id = k.id
                ORDER BY a.id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function close(): void
    {
        $this->conn->close();
    }
}
