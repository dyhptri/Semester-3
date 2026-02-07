<?php

namespace App\Controllers;

use App\Models\Roles;

class RolesController
{
    private $roleModel;

    public function __construct()
    {
        // Load DB
        $config = require __DIR__ . '/../../config/database.php';

        $this->roleModel = new Roles    ($config['pdo']);
    }

    // List data
    public function index()
    {
        $roles = $this->roleModel->getAll();
        require __DIR__ . '/../../views/admin/Roles/index.php';
    }

    // Halaman form create
    public function create()
    {
        require __DIR__ . '/../../views/admin/Roles/create.php';
    }

    // Proses simpan
    public function store()
    {
        $name = $_POST['role_name'] ?? null;
        $code = $_POST['role_code'] ?? null;

        if ($name && $code) {
            $this->roleModel->create($name, $code);
            header("Location: /roles");
            exit;
        }

        die("Field tidak boleh kosong");
    }

    // Halaman edit
    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) die("ID tidak ditemukan");

        $role = $this->roleModel->getById($id);

        require __DIR__ . '/../../views/admin/Roles/edit.php';
    }

    // Proses update
    public function update()
    {
        $id   = $_POST['id'] ?? null;
        $name = $_POST['role_name'] ?? null;
        $code = $_POST['role_code'] ?? null;

        if ($id && $name && $code) {
            $this->roleModel->update($id, $name, $code);
            header("Location: /roles");
            exit;
        }

        die("Input tidak lengkap");
    }

    // Proses delete
    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->roleModel->delete($id);
            header("Location: /roles");
            exit;
        }

        die("ID tidak valid");
    }
}
