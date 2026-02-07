<?php
if (isset($_POST["submit"])) {
    $targetDirectory = "documents/"; //Direktori tujuan untuk menyimpan file
    $targetFile = $targetDirectory . basename($_FILES["documentsToUpload"]["name"]);
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowedExtensions = array("txt", "pdf", "doc", "docx");
    $maxFileSize = 10*1024*1024;

    if (in_array($fileType, $allowedExtensions) && $_FILES["documentsToUpload"]["size"] <= $maxFileSize) {
        if (move_uploaded_file($_FILES["documentsToUpload"]["tmp_name"], $targetFile)) {
            echo "File berhasil diunggah.";
        }
        else {
            echo "Gagal mengunggah file.";
        }
    }
    else{
        echo "FIle tidak valid atau melebihi ukuran maksimum yang diizinkan";
    }
}
?>



<?php
// if (isset($_POST["submit"])) {
//     $targetDirectory = "uploads/"; // Direktori tujuan untuk menyimpan file
//     $targetFile = $targetDirectory . basename($_FILES["fileToUpload"]["name"]);
//     $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

//     $allowedExtensions = array("jpg", "jpeg", "png", "gif");

//     $maxFileSize = 5 * 1024 * 1024;

//     if (in_array($fileType, $allowedExtensions) && $_FILES["fileToUpload"]["size"] <= $maxFileSize) {
//         if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
//             echo "File berhasil diunggah.";

//             echo "<h3>Preview Thumbnail:</h3>";
//             echo "<img src='$targetFile' width='200' style='height:auto; border:1px solid #ccc; margin-top:10px;'>";

//         } else {
//             echo "Gagal mengunggah file.";
//         }
//     } else {
//         echo "File tidak valid atau melebihi ukuran maksimum yang diizinkan.";
//     }
// }
?>


<?php
// if (isset($_POST["submit"])) {
//     $targetDirectory = "uploads/"; //Direktori tujuan untuk menyimpan file
//     $targetFile = $targetDirectory . basename($_FILES["fileToUpload"]["name"]);

//     if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
//         echo "File berhasil diunggah.";
//     }
//     else {
//         echo "Gagal mengunggah file.";

//     }
//  }
?>
