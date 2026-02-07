<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="upload.css">
    <title>Unggah File Dokumen </title>
</head>
<body>
    <div class="upload-form-container">
        <h2>Unggah File Dokumen Berikut</h2>
        <form id="upload-form" action="upload.php" method="post" enctype="multipart/form-data">
            <div class="file-input-container">
                <p>Masukan KTP</p><br>
                <input type="file" name="file" id="file" class="file-input" accept=".jpg, .jpeg, .png">
                <label for="file" class="file-label">Pilih File</label>
                <button type="submit" name="submit" class="upload-button" id="upload-button" disabled>Unggah</button>
            </div>
            <div class="file-input-container">
                <P>Masukan KK</P>
                <input type="file" name="file2" id="file2" class="file-input" accept=".pdf, .doc, .docx">
                <label for="file2" class="file-label">Pilih file</label>
                <button type="submit" name="submit" class="upload-button" id="upload-button2" disabled>Unggah</button>
            </div><br>
        </form>
        <div id="status" class="upload-status"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="upload.js"></script>
</body>
</html>









<!-- <!DOCTYPE html>
<html>
    <head>
        <title>Unggah File Dokumen</title>
    </head>
    <body>
        <form id="upload-form" action="upload_ajax.php" method="post" enctype="multipart/form-data">
            <input type="file" name="file" multiple="multiple" id="file">
            <input type="submit" name="submit" value="Unggah">
        </form>
        <div id="status"></div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="upload.js"></script>
    </body>
</html> -->