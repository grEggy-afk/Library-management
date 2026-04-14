<?php





if($SERVER['REQUEST_METHOD'] !== 'POST'){
    header
    exit;
}

$full_name = cleanInput($_POST['full_name'] ?? ''));
$username = strtolower(cleanInput)($_POST['full_name'] ?? ''));
$password = $_POST
$confirm = $_POST
$role = 'staff';


if (!preg_match('/^[a-z0-9_\\'))


    $stmt = $conn -> prepare("SELECT id FROM users WHERE username = ?");
    $stmt -> bind_param ("s", &)