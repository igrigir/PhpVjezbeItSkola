<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'models/Images.php';

$image = new Images();

$uploadedCount = 0;
$_SESSION['ImageErrors'] = []; // uvijek array


try {
    if (!isset($_FILES['profileImage'])) {
        throw new Exception("No file input named 'profileImage' received.");
    }

    $image->createUploadDir('./uploads');

    foreach ($_FILES['profileImage']['name'] as $key => $fileName) {

        if (empty($fileName)) {
            continue;
        }

        // Ako je PHP prijavio upload error (npr. prevelik fajl, prekid itd.)
        $phpUploadError = $_FILES['profileImage']['error'][$key];
        if ($phpUploadError !== UPLOAD_ERR_OK) {
            $_SESSION['ImageErrors'][] = "Upload error ($fileName): code $phpUploadError";
            continue;
        }

        $size = (int)$_FILES['profileImage']['size'][$key];
        if (!$image->isValidSize($size)) {
            $_SESSION['ImageErrors'][] = "Slika je prevelika: $fileName (max 2MB)";
            continue;
        }

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (!$image->isValidExtension($ext)) {
            $_SESSION['ImageErrors'][] = "Nije dobra ekstenzija: $fileName (dozvoljeno: jpg, jpeg, png, gif)";
            continue;
        }

        $tmpName = $_FILES['profileImage']['tmp_name'][$key];

        $info = @getimagesize($tmpName);
        if ($info === false) {
            $_SESSION['ImageErrors'][] = "Fajl nije validna slika: $fileName";
            continue;
        }

        [$width, $height] = $info;
        if (!$image->isValidProportion((int)$width, (int)$height)) {
            $_SESSION['ImageErrors'][] = "Slika je preširoka/previsoka: $fileName (max 768x1024)";
            continue;
        }

        // random ime sa originalnom ekstenzijom
        $randomName = $image->generateRandomName($ext);

        // upload + save
        $image->upload($tmpName, $randomName, "uploads");
        $image->saveToDatabase($randomName);

        $uploadedCount++;
        $_SESSION['ImageErrors'][] = "Upload OK: $randomName";
    }
    
} catch (Throwable $e) {
    $_SESSION['ImageErrors'][] = "Error: " . $e->getMessage();
}


header("Location: images.php?success=1&uploaded=" . $uploadedCount);
exit;
