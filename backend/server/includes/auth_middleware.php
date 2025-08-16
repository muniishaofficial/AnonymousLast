<?php
function requireAuth()
{
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['isLoggedIn']) || !$_SESSION['isLoggedIn']) {
        header('Location: /Anonymous/backend/login.php');
        exit;
    }
}

function requireModerator()
{
    requireAuth();
    if (!$_SESSION['is_moderator']) {
        header('Location: /Anonymous/backend/dashboard.php');
        exit;
    }
}

function getUserData()
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'avatar' => $_SESSION['avatar'],
        'trust_score' => $_SESSION['trust_score'],
        'is_moderator' => $_SESSION['is_moderator']
    ];
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'];
}

function isModerator()
{
    return isLoggedIn() && $_SESSION['is_moderator'];
}
?>