<?php
require_once __DIR__ . '/../utils/env.php'; // affichage des erreurs (dev / prod)
require_once __DIR__ . '/../utils/security.php';
/* ---------------------------------------------------------
   PHOTO DE PROFIL
   - 2 Mo maximum, PNG / JPG / GIF / WebP seulement
   - l'image est réencodée en PNG (512 px max) : on ne garde
     jamais le fichier envoyé tel quel
   - enregistrée dans userfiles/<id>/Account-Logo.png
--------------------------------------------------------- */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

const PICTURE_MAX_SIZE      = 2 * 1024 * 1024; // 2 Mo
const PICTURE_MAX_INPUT_DIM = 5000;            // refuse les images énormes (mémoire)
const PICTURE_OUTPUT_DIM    = 512;             // taille max enregistrée

/** Retourne un message d'erreur, ou null si tout s'est bien passé. */
function saveProfilePicture(array $file, int $userId): ?string {
    switch ($file['error'] ?? UPLOAD_ERR_NO_FILE) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return 'Please choose an image first.';
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'The image must be 2 MB max.';
        default:
            return 'Error while uploading the file.';
    }

    if ($file['size'] > PICTURE_MAX_SIZE) {
        return 'The image must be 2 MB max.';
    }

    // Vrai type du fichier (on ne fait pas confiance au nom ni à l'extension)
    $info = @getimagesize($file['tmp_name']);
    $loaders = [
        IMAGETYPE_PNG  => 'imagecreatefrompng',
        IMAGETYPE_JPEG => 'imagecreatefromjpeg',
        IMAGETYPE_GIF  => 'imagecreatefromgif',
        IMAGETYPE_WEBP => 'imagecreatefromwebp',
    ];
    if (!$info || !isset($loaders[$info[2]])) {
        return 'Only PNG, JPG, GIF or WebP images are allowed.';
    }

    [$width, $height] = $info;
    if ($width < 1 || $height < 1 || $width > PICTURE_MAX_INPUT_DIM || $height > PICTURE_MAX_INPUT_DIM) {
        return 'The image must be ' . PICTURE_MAX_INPUT_DIM . ' x ' . PICTURE_MAX_INPUT_DIM . ' pixels max.';
    }

    $source = @$loaders[$info[2]]($file['tmp_name']);
    if (!$source) {
        return 'This image could not be read.';
    }

    // Réduction (on garde les proportions)
    $scale     = min(1, PICTURE_OUTPUT_DIM / max($width, $height));
    $newWidth  = max(1, (int)round($width * $scale));
    $newHeight = max(1, (int)round($height * $scale));

    $output = imagecreatetruecolor($newWidth, $newHeight);
    imagealphablending($output, false);
    imagesavealpha($output, true);
    imagefill($output, 0, 0, imagecolorallocatealpha($output, 0, 0, 0, 127)); // fond transparent
    imagecopyresampled($output, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    $uploadDir = __DIR__ . '/../userfiles/' . $userId;
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        return 'Error while saving the image.';
    }

    // Écriture dans un fichier temporaire puis remplacement : jamais d'image à moitié écrite
    $tmpPath  = $uploadDir . '/Account-Logo.tmp.png';
    $destPath = $uploadDir . '/Account-Logo.png';
    $saved    = imagepng($output, $tmpPath, 6);

    if (!$saved || !rename($tmpPath, $destPath)) {
        @unlink($tmpPath);
        return 'Error while saving the image.';
    }

    return null;
}

requireCsrf('../myAccount.php');

$error = saveProfilePicture($_FILES['picture_change'] ?? [], (int)$_SESSION['user_id']);

if ($error === null) {
    $_SESSION['success'] = 'Profile picture updated successfully.';
} else {
    $_SESSION['errors'] = [$error];
}

header('Location: ../myAccount.php');
exit;
