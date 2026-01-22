<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "models/Images.php";

$img = new Images();
$images = $img->getAllImages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Image Gallery</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="page-container">

    <h1 class="page-title">Image Gallery</h1>

    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>

        <div class="alert-success">

            <?php if ((int)($_GET['uploaded'] ?? 0) > 0): ?>
                <strong>Upload completed!</strong>
                <div>Uploaded count: <em><?= htmlspecialchars($_GET['uploaded']) ?></em></div>
            <?php else: ?>
                <strong>No images were uploaded.</strong>
            <?php endif; ?>
            <?php unset($_SESSION['uploaded']); ?>
            

            <?php if (!empty($_SESSION['ImageErrors'])): ?>
                <div class="alert-messages">
                    <?php foreach ($_SESSION['ImageErrors'] as $msg): ?>
                        <p><?= htmlspecialchars($msg) ?></p>
                    <?php endforeach; ?>

                    <?php unset($_SESSION['ImageErrors']); ?>

                </div>
            <?php endif; ?>

        </div>
    <?php endif; ?>

    <div class="top-actions">
        <a href="index.php" class="btn-primary">Upload new image</a>
    </div>


    <?php if (count($images) > 0): ?>
        <div class="gallery">
            <?php foreach ($images as $image): ?>
                <div class="gallery-item">
                    <img
                        class="thumb"
                        src="uploads/<?= htmlspecialchars($image['image']) ?>"
                        alt="Image"
                        onclick="openModal('uploads/<?= htmlspecialchars($image['image']) ?>')"
                    />
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No pictures in database.</p>
    <?php endif; ?>

</div> <!-- /page-container -->

<div id="modal" class="modal" onclick="closeModal()">
    <span class="close" onclick="closeModal()">&times;</span>
    <img class="modal-img" id="modalImg" alt="Modal image">
</div>

<script>

function openModal(imgSrc) {
    var modal = document.getElementById('modal');
    var modalImg = document.getElementById('modalImg');

    modal.style.display = 'flex';
    modalImg.src = imgSrc;

    setTimeout(function() {
        modalImg.classList.add('show');
    }, 10);
}


function closeModal() {
    var modal = document.getElementById('modal');
    var modalImg = document.getElementById('modalImg');

    modalImg.classList.remove('show');

    setTimeout(function() {
        modal.style.display = 'none';
    }, 300);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>

</body>
</html>
