<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>

<body>
    <div class="container">
        <!-- Sidebar -->
        ?<?php include __DIR__ . '/sidebar.php' ?>

        <!-- Overlay untuk mobile -->
        <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

        <!-- Main Content -->
        <main class="main-content" id="mainContent">
            <!-- Topbar -->
            <?php include __DIR__ . '/navbar.php' ?>

            <!-- Content -->
            <div class="content">
                <!-- Form Card -->
                <div class="card">
                    <h2 class="card-title">Tambah Data Baru</h2>
                    <form id="dataForm">
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="telepon">Telepon</label>
                            <input type="tel" id="telepon" required>
                        </div>
                        <div class="form-group">
                            <label for="jabatan">Jabatan</label>
                            <select id="jabatan" required>
                                <option value="">Pilih Jabatan</option>
                                <option value="Manager">Manager</option>
                                <option value="Staff">Staff</option>
                                <option value="Developer">Developer</option>
                                <option value="Designer">Designer</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Simpan Data</button>
                        <button type="button" class="btn btn-danger" id="cancelBtn" style="display:none;" onclick="cancelEdit()">Batal</button>
                    </form>
                </div>

                <!-- Table Card -->
                <div class="card">
                    <h2 class="card-title">Data Karyawan</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Jabatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="dataTable">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../../../assets/js/main.js">

    </script>
</body>

</html>