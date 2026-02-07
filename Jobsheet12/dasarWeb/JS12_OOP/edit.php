<?php
require_once 'crud.php';

$crud = new Crud();

// 1. Get the ID from the URL
$id = $_GET['id'];

// 2. Read the existing data for that ID
$tampil = $crud->readById($id);

// 3. Handle the form submission (UPDATE request)
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $jabatan = $_POST['jabatan'];
    $keterangan = $_POST['keterangan'];
    
    // The $id must also be retrieved from the form, since it was passed as a hidden field
    // (Wait, the code in the image uses $id from $_GET. If the ID is not passed via the form,
    // this relies on the ID still being set from the initial GET request.)
    
    // Using the ID from the initial GET request is common but safer to get it from the form.
    // For now, we rely on the $id from line 7 being available.
    $crud->update($id, $jabatan, $keterangan);
    
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jabatan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Jabatan</h2>
    <form method="post" action="">
        <div class="form-group">
            <label for="jabatan">Jabatan:</label>
            <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo $tampil['jabatan']; ?>" required>
        </div>
        <div class="form-group">
            <label for="keterangan">Keterangan:</label>
            <textarea class="form-control" id="keterangan" name="keterangan" cols="30" rows="3" required><?php echo $tampil['keterangan']; ?></textarea>
        </div>
        <input type="hidden" name="id" value="<?php echo $tampil['id']; ?>">
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>