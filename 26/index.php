<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload</title>
    <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body class="upload-page">
  <div class="upload-wrapper">
    <div class="upload-container">

      <h1 class="upload-title">Image Upload</h1>

      <form method="post" action="upload.php" enctype="multipart/form-data">
        <label class="upload-label">Select image for upload</label>
        <input class="upload-file" type="file" name="profileImage[]" multiple>
        <button class="upload-btn" type="submit">Upload Image</button>
        <div class="upload-help">
          Allowed formats: JPG, JPEG, PNG, GIF  <br>
          Max file size: 2MB >br>
          Maximum dimensions: 768x1024px
        </div>
      </form>

      <a class="upload-link" href="images.php">View image gallery</a>

    </div>
  </div>
</body>

</html>





