<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Roles</title>
    <link rel="stylesheet" href="../../../../assets/css/style.css">
</head>

<body>
    <div class="container">

        <!-- Sidebar -->
        <?php include __DIR__ . '../../../layouts/sidebar.php'; ?>

        <!-- Overlay (Mobile) -->
        <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

        <!-- Main Content -->
        <main class="main-content" id="mainContent">

            <!-- Navbar -->
            <?php include __DIR__ . '../../../layouts/navbar.php'; ?>

            <!-- Content -->
            <div class="content">

                <!-- Card -->
                <div class="card">
                    <h2 class="card-title">Data Roles</h2>

                    <div style="margin-bottom: 16px;">
                        <a href="roles.php?action=create" class="button-primary">Tambah Role</a>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Role Name</th>
                                    <th>Role Code</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($roles)) : ?>
                                    <?php $no = 1;
                                    foreach ($roles as $row) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $row['role_name']; ?></td>
                                            <td><?= $row['role_code']; ?></td>
                                            <td>
                                                <a href="roles.php?action=edit&id=<?= $row['id']; ?>" class="button-small">
                                                    Edit
                                                </a>
                                                <a href="roles.php?action=delete&id=<?= $row['id']; ?>"
                                                    class="button-danger button-small"
                                                    onclick="return confirm('Hapus data ini?')">
                                                    Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="4" style="text-align:center;">
                                            Tidak ada data
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                </div>

            </div>
        </main>
    </div>

    <script src="../../../../assets/js/main.js"></script>
</body>

</html>