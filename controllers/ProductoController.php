<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../DAO/ProductoDAO.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado.");
}

$dao = new ProductoDAO($conexion);
$action = isset($_GET['action']) ? $_GET['action'] : '';

function handleUpload($fileInputName) {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return null; // No file or error uploading
    }

    $file = $_FILES[$fileInputName];
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($mime, $allowedMimes) || !in_array($ext, $allowedExts)) {
        return false; // Invalid file type
    }

    $newName = uniqid('prod_') . '.' . $ext;
    $destPath = __DIR__ . '/../assets/imagenes/productos/' . $newName;

    if (move_uploaded_file($file['tmp_name'], $destPath)) {
        return 'assets/imagenes/productos/' . $newName;
    }

    return null;
}

if ($action == 'create') {
    $img1 = handleUpload('imagen1');
    $img2 = handleUpload('imagen2');
    $img3 = handleUpload('imagen3');
    
    // If handleUpload returns false, it means invalid file type. We just save null to prevent shells, or we could reject entirely. We'll save null.
    $img1 = $img1 === false ? null : $img1;
    $img2 = $img2 === false ? null : $img2;
    $img3 = $img3 === false ? null : $img3;

    $dto = new ProductoDTO(
        null,
        $_POST['codigo'] ?? '',
        $_POST['nombre'] ?? '',
        $_POST['descripcion'] ?? '',
        floatval($_POST['precio'] ?? 0),
        intval($_POST['stock'] ?? 0),
        intval($_POST['stock_minimo'] ?? 5),
        $img1,
        $img2,
        $img3
    );
    $dao->create($dto);
    header("Location: ../index.php?view=Productos/lista&res=success");
    exit;
}

if ($action == 'update') {
    $id = intval($_POST['id']);
    $oldProduct = $dao->getById($id);
    
    $img1 = handleUpload('imagen1');
    $img2 = handleUpload('imagen2');
    $img3 = handleUpload('imagen3');

    // If a new image was uploaded, we use it. Otherwise, keep the old one. If marked for deletion, we could remove it, but for now we just overwrite or keep.
    $img1 = $img1 ? $img1 : $oldProduct->imagen1;
    $img2 = $img2 ? $img2 : $oldProduct->imagen2;
    $img3 = $img3 ? $img3 : $oldProduct->imagen3;

    // Check if user requested to remove images
    if (isset($_POST['remove_img1']) && $_POST['remove_img1'] == '1') {
        if ($oldProduct->imagen1 && file_exists(__DIR__ . '/../' . $oldProduct->imagen1)) unlink(__DIR__ . '/../' . $oldProduct->imagen1);
        $img1 = null;
    }
    if (isset($_POST['remove_img2']) && $_POST['remove_img2'] == '1') {
        if ($oldProduct->imagen2 && file_exists(__DIR__ . '/../' . $oldProduct->imagen2)) unlink(__DIR__ . '/../' . $oldProduct->imagen2);
        $img2 = null;
    }
    if (isset($_POST['remove_img3']) && $_POST['remove_img3'] == '1') {
        if ($oldProduct->imagen3 && file_exists(__DIR__ . '/../' . $oldProduct->imagen3)) unlink(__DIR__ . '/../' . $oldProduct->imagen3);
        $img3 = null;
    }

    $dto = new ProductoDTO(
        $id,
        $_POST['codigo'] ?? '',
        $_POST['nombre'] ?? '',
        $_POST['descripcion'] ?? '',
        floatval($_POST['precio'] ?? 0),
        intval($_POST['stock'] ?? 0),
        intval($_POST['stock_minimo'] ?? 5),
        $img1,
        $img2,
        $img3
    );
    $dao->update($dto);
    header("Location: ../index.php?view=Productos/lista&res=updated");
    exit;
}

if ($action == 'add_stock') {
    $id = intval($_POST['id']);
    $cantidad = intval($_POST['cantidad']);
    $dao->addStock($id, $cantidad);
    
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : '../index.php?view=Productos/lista';
    header("Location: $redirect&res=stock_added");
    exit;
}

if ($action == 'remove_stock') {
    $id = intval($_POST['id']);
    $cantidad = intval($_POST['cantidad']);
    
    // Check current stock and validate
    $product = $dao->getById($id);
    if ($product && $product->stock >= $cantidad) {
        $dao->removeStock($id, $cantidad);
        $newStock = $product->stock - $cantidad;
        
        $res = ($newStock <= $product->stock_minimo) ? 'low_stock_warning' : 'stock_removed';
        header("Location: ../index.php?view=Productos/lista&res=$res");
    } else {
        header("Location: ../index.php?view=Productos/lista&res=error_stock");
    }
    exit;
}

if ($action == 'delete') {
    $id = intval($_GET['id']);
    $oldProduct = $dao->getById($id);
    if ($oldProduct) {
        if ($oldProduct->imagen1 && file_exists(__DIR__ . '/../' . $oldProduct->imagen1)) unlink(__DIR__ . '/../' . $oldProduct->imagen1);
        if ($oldProduct->imagen2 && file_exists(__DIR__ . '/../' . $oldProduct->imagen2)) unlink(__DIR__ . '/../' . $oldProduct->imagen2);
        if ($oldProduct->imagen3 && file_exists(__DIR__ . '/../' . $oldProduct->imagen3)) unlink(__DIR__ . '/../' . $oldProduct->imagen3);
    }
    $dao->delete($id);
    header("Location: ../index.php?view=Productos/lista&res=deleted");
    exit;
}
?>
