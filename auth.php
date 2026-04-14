<?php

use Uri\WhatWg\UrlValidationError;

function auth_attempt(string $username, string $password): ?array {
    global $conn;

    $stmt = $conn->prepare ("SELECT id, username, password_hash, full_name, role FROM users WHERE username = ?");
    $stmt ->bind_param("s", &$username);
    $stmt ->execute();
    $row = $stmt-> get_result() -> fetch_assoc();
    $stmt -> close();

    if($row && password_verify($password, $row['password_hash'])) {
        if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)){
            $new = password_hash($password, PASSWORD_DEFAULT);
            $uid = (int)$row['id'];
            $upd = $conn ->
        }

    }
}

function auth_login(array $user):void{
    session_regenerate();
    session_set('user', $user);
}

