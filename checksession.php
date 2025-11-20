<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Check if user is logged in ---
function checkUser() {
    $_SESSION['URI'] = '';
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == 1) {
        return TRUE;
    } else {
        $_SESSION['URI'] = '/' . $_SERVER['REQUEST_URI'];
        header("Location: /bnb/login.php", true, 303);
        exit();
    }
}

// --- Show login status ---
function loginStatus() {
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == 1) {
        $un = $_SESSION['username'];
        echo "<h6>Logged in as $un</h6>";
    } else {
        echo "<h5>Logged Out</h5>";
    }
}

// --- Login user and redirect ---
function login($id, $username) {
    $_SESSION['loggedin'] = 1;
    $_SESSION['userid'] = $id;
    $_SESSION['username'] = $username;

    $uri = isset($_SESSION['URI']) && !empty($_SESSION['URI']) ? $_SESSION['URI'] : '/bnb/index.php';
    $_SESSION['URI'] = '';

    header("Location: $uri", true, 303);
    exit();
}

// --- Logout user ---
function logout() {
    $_SESSION['loggedin'] = 0;
    $_SESSION['userid'] = -1;
    $_SESSION['username'] = '';
    $_SESSION['URI'] = '';
    header("Location: /bnb/login.php", true, 303);
    exit();
}
?>