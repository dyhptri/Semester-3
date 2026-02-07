<?php

namespace App\Models;

use PDO;

class Roles
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil semua data
    public function getAll()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM roles ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil berdasarkan ID
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM roles WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Insert data
    public function create($name, $code)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO roles (role_name, role_code)
            VALUES (:name, :code)
        ");

        return $stmt->execute([
            ':name' => $name,
            ':code' => $code
        ]);
    }

    // Update data
    public function update($id, $name, $code)
    {
        $stmt = $this->pdo->prepare("
            UPDATE roles SET role_name = :name, role_code = :code
            WHERE id = :id
        ");

        return $stmt->execute([
            ':name' => $name,
            ':code' => $code,
            ':id'   => $id
        ]);
    }

    // Hapus data
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM roles WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
