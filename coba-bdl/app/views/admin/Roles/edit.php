<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Role</title>
    <link rel="stylesheet" href="../../../../assets/css/style.css">
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <?php include __DIR__ . '../../../layouts/sidebar.php'; ?>

    <!-- Overlay -->
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">

        <!-- Navbar -->
        <?php include __DIR__ . '../../../layouts/navbar.php'; ?>

        <div class="content">

            <div class="card">
                <h2 class="card-title">Edit Role</h2>

                <form action="roles.php?action=update" method="POST">

                    <input type="hidden" name="id" value="<?= $role['id']; ?>">

                    <div class="form-group">
                        <label>Nama Role</label>
                        <input type="text" name="role_name" 
                               value="<?= $role['role_name']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kode Role</label>
                        <input type="text" name="role_code" 
                               value="<?= $role['role_code']; ?>" required>
                    </div>

                    <button type="submit" class="button-primary">Update</button>
                    <a href="roles.php?action=index" class="button-secondary">Kembali</a>
                </form>

            </div>
        </div>

    </main>

</div>

<script src="../../../../assets/js/main.js"></script>
</body>

</html>
