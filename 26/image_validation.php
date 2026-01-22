<?php

/**
 * Functions for image validation and processing
 */


function checkImageSize($imageSize, $maxSize = 2097152) {
    if ($imageSize > $maxSize) {
        return "Image too big";
    }
    return true;
}

function checkImageExtension($fileName, $allowedExtensions = ["jpg", "jpeg", "png", "gif"]) {
    $imageType = pathinfo($fileName, PATHINFO_EXTENSION);
    
    if (!in_array(strtolower($imageType), $allowedExtensions)) {
        return "Bad image format";
    }
    return true;
}

function checkImageDimensions($tmpFileName, $maxWidth = 1920, $maxHeight = 1024) {
    $imageInfo = getimagesize($tmpFileName);
    
    if ($imageInfo === false) {
        return "File is not an image";
    }
    
    list($width, $height) = $imageInfo;
    
    if ($width > $maxWidth || $height > $maxHeight) {
        return "Image dimensions cannot be larger than {$maxWidth}x{$maxHeight}";
    }
    return true;
}


function generateImageName($originalFileName) {
    $extension = pathinfo($originalFileName, PATHINFO_EXTENSION);
    return time() . "." . $extension;
}


function createUploadDirectory($uploadDir) {
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            return "Failed to create directory";
        }
    }
    return true;
}

function validateImage($fileInfo, $options = []) {
    $defaults = [
        'maxSize' => 2097152,
        'allowedExtensions' => ["jpg", "jpeg", "png", "gif"],
        'maxWidth' => 1920,
        'maxHeight' => 1024,
        'uploadDir' => "./uploads/"
    ];
    
    $options = array_merge($defaults, $options);

    $sizeCheck = checkImageSize($fileInfo['size'], $options['maxSize']);
    if ($sizeCheck !== true) {
        return ['success' => false, 'message' => $sizeCheck, 'data' => null];
    }
    
    $extensionCheck = checkImageExtension($fileInfo['name'], $options['allowedExtensions']);
    if ($extensionCheck !== true) {
        return ['success' => false, 'message' => $extensionCheck, 'data' => null];
    }
    
    $dimensionCheck = checkImageDimensions($fileInfo['tmp_name'], $options['maxWidth'], $options['maxHeight']);
    if ($dimensionCheck !== true) {
        return ['success' => false, 'message' => $dimensionCheck, 'data' => null];
    }
    
    $dirCheck = createUploadDirectory($options['uploadDir']);
    if ($dirCheck !== true) {
        return ['success' => false, 'message' => $dirCheck, 'data' => null];
    }
    
    $newFileName = generateImageName($fileInfo['name']);
    $finalPath = rtrim($options['uploadDir'], '/\\') . DIRECTORY_SEPARATOR . $newFileName;
    
    return [
        'success' => true,
        'message' => 'Validation successful',
        'data' => [
            'originalName' => $fileInfo['name'],
            'newName' => $newFileName,
            'finalPath' => $finalPath,
            'tmpName' => $fileInfo['tmp_name']
        ]
    ];
}

?>