<?php
if (isset($_FILES['file'])) {
    $errors = array();
    $file_name = $_FILES['file']['name'];
    $file_size = $_FILES['file']['size'];
    $file_tmp1 = $_FILES['file']['tmp_name'];
    $file_type = $_FILES['file']['type'];
    @$file_ext = strtolower("" . end(explode('.', $_FILES['file']['name'])). "");
    $extensions1 = array("jpeg", "jpg", "png");
    

    if (in_array($file_ext, $extensions1) === false) {
        $errors[] = "Ekstensi file yang diizinkan adalah JPEG, JPG, atau PNG.";
    }

    if ($file_size > 2097152) {
        $errors[] = "Ukuran file tidak boleh lebih dari 2 MB";
    }

    if (empty($errors) == true) {
        move_uploaded_file($file_tmp1, "documents/" . $file_name);
        echo "File $file_name berhasil diunggah.";
    } else {
        echo implode(" ", $errors);
    }
}

if (isset($_FILES['file2'])) {
    $errors = array();
    $file_name = $_FILES['file2']['name'];
    $file_size = $_FILES['file2']['size'];
    $file_tmp2 = $_FILES['file2']['tmp_name'];
    $file_type = $_FILES['file2']['type'];
    @$file_ext2 = strtolower("" . end(explode('.', $_FILES['file2']['name'])). "");
    $extensions2 = array("pdf", "doc", "docx");
    

    if (in_array($file_ext2, $extensions2) === false) {
        $errors[] = "Ekstensi file yang diizinkan adalah pdf, JPG, atau PNG.";
    }

    if ($file_size > 2097152) {
        $errors[] = "Ukuran file tidak boleh lebih dari 2 MB";
    }
    if (empty($errors) == true) {
        move_uploaded_file($file_tmp2, "documents/" . $file_name);
        echo "File $file_name berhasil diunggah.";
    } else {
        echo implode(" ", $errors);
    }
}
?>