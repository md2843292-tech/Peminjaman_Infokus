<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function setFlash($icon, $title, $text) {
    $_SESSION['flash'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text
    ];
}

