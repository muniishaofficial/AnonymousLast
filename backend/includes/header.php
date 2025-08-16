<?php
// Language toggler logic
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] === 'so' ? 'so' : 'en';
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . '/../lang_' . $lang . '.php';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">

<!-- doccure/  30 Nov 2019 04:11:34 GMT -->

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Anony - Anonymous Social Platform</title>

    <!-- Favicons -->
    <link type="image/x-icon" href="assets/img/B.jpg" rel="icon">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontaweadsome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="assets/css/feathericon.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
            <script src="assets/js/html5shiv.min.js"></script>
            <script src="assets/js/respond.min.js"></script>
        <![endif]-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <header class="header">
            <nav class="navbar navbar-expand-lg header-nav">
                <div class="navbar-header">
                    <a id="mobile_btn" href="javascript:void(0);">
                        <span class="bar-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </a>
                    <a href="./index.php" class="navbar-brand logo">
                        <img src="assets/img/footerlogo.png" class="img-fluid" alt="Logo">
                    </a>
                </div>
                <div class="main-menu-wrapper">
                    <div class="menu-header">
                        <a href="index.php" class="menu-logo">
                            <img src="assets/img/B.jpg" class="img-fluid" alt="Logo">
                        </a>
                        <a id="menu_close" class="menu-close" href="javascript:void(0);">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <ul class="main-nav">
                        <li class="">
                            <a href="index.php"><?= $dict['home'] ?></a>
                        </li>
                        <li class="">
                            <a href="#about"><?= $dict['about'] ?></a>
                        </li>
                        <li class="">
                            <a href="#team"><?= $dict['our_team'] ?></a>
                        </li>
                        <li class="">
                            <a href="#features"><?= $dict['features'] ?></a>
                        </li>
                        <li class="has-submenu">
                            <a href="#"><?= $dict['discussions'] ?><i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li><a href="posts.php">All</a></li>
                                <li><a href="posts.php?category=NO_CATEGORY">No Category</a></li>
                                <li><a href="posts.php?category=MENTAL_HEALTH">Mental Health</a></li>
                                <li><a href="posts.php?category=GENDER_BASED_VIOLENCE">Gender Based Violence</a></li>
                                <li><a href="posts.php?category=FGM_AND_REPRODUCTIVE_HEALTH">FGM & Reproductive
                                        Health</a></li>
                                <li><a href="posts.php?category=EARLY_MARRIAGE_AND_MOTHERHOOD">Early Marriage &
                                        Motherhood</a></li>
                                <li><a href="posts.php?category=FAMILY_AND_PARENTING">Family & Parenting</a></li>
                                <li><a href="posts.php?category=SELF_CONFIDENCE_AND_EMPOWERMENT">Self Confidence &
                                        Empowerment</a></li>
                                <li><a href="posts.php?category=SPIRITUAL_AND_COMMUNITY_SUPPORT">Spiritual & Community
                                        Support</a></li>
                            </ul>
                        </li>
                        <?php if (isset($_SESSION['admin_id'])): ?>
                            <li class="login-link">
                                <a href="server/admin/"><?= $dict['admin_dashboard'] ?></a>
                            </li>
                        <?php elseif (isset($_SESSION['user_id'])): ?>
                            <li class="has-submenu">
                                <a href="#">Pages <i class="fas fa-chevron-down"></i></a>
                                <ul class="submenu">
                                    <?php if (!isset($_SESSION['is_moderator']) || !$_SESSION['is_moderator']): ?>
                                        <li><a href="posts.php"><?= $dict['posts'] ?></a></li>
                                    <?php endif; ?>
                                    <li><a href="counseling.php"><?= $dict['counseling'] ?></a></li>
                                    <li><a href="counseling.php"><?= $dict['categories'] ?></a></li>
                                </ul>
                            </li>
                            <li class="login-link">
                                <a href="dashboard.php"><?= $dict['dashboard'] ?></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <ul class="nav header-navbar-rht">
                    <li class="nav-item">
                        <a class="nav-link" href="?lang=<?= $lang === 'en' ? 'so' : 'en' ?>"
                            title="<?= $lang === 'en' ? 'Switch to Somali' : 'Switch to English' ?>">
                            <img src="assets/img/flags/<?= $lang === 'en' ? 'so.png' : 'gp.png' ?>"
                                alt="<?= $lang === 'en' ? 'Somali' : 'English' ?>"
                                style="width: 20px; height: 15px; border-radius: 2px;">
                        </a>
                    </li>
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="server/admin/">
                                <i class="fas fa-user-shield"></i>
                                <?= htmlspecialchars($_SESSION['username']) ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="logout.php"><?= $dict['logout'] ?></a>
                        </li>
                    <?php elseif (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="dashboard.php">
                                <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="logout.php"><?= $dict['logout'] ?></a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="login.php"><?= $dict['login'] ?> /
                                <?= $dict['register'] ?></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
        <!-- /Header -->
        <script>
        </script>
        <!-- Floating WhatsApp Chat Button -->
        <style>
            #whatsapp-float-btn {
                position: fixed;
                bottom: 30px;
                right: 30px;
                z-index: 9999;
                background: #25d366;
                color: #fff;
                border-radius: 50%;
                width: 60px;
                height: 60px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                cursor: pointer;
                font-size: 32px;
            }

            #whatsapp-chat-popup {
                display: none;
                position: fixed;
                bottom: 100px;
                right: 30px;
                z-index: 10000;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                padding: 20px;
                width: 320px;
            }

            #whatsapp-chat-popup textarea {
                width: 100%;
                border-radius: 8px;
                border: 1px solid #ddd;
                padding: 8px;
                margin-bottom: 10px;
                resize: none;
            }

            #whatsapp-chat-popup .close-btn {
                position: absolute;
                top: 8px;
                right: 12px;
                background: none;
                border: none;
                font-size: 18px;
                color: #888;
                cursor: pointer;
            }
        </style>
        <div id="whatsapp-float-btn" title="Live Chat">
            <i class="fab fa-whatsapp"></i>
        </div>
        <div id="whatsapp-chat-popup">
            <button class="close-btn"
                onclick="document.getElementById('whatsapp-chat-popup').style.display='none'">&times;</button>
            <h5>Live Chat (WhatsApp)</h5>
            <textarea id="wa-chat-msg" rows="3" placeholder="Type your message..."></textarea>
            <button class="btn btn-success btn-block" onclick="sendWhatsAppMessage()">Send to WhatsApp</button>
        </div>
        <script>
            document.getElementById('whatsapp-float-btn').onclick = function () {
                var popup = document.getElementById('whatsapp-chat-popup');
                popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
            };
            function sendWhatsAppMessage() {
                var msg = document.getElementById('wa-chat-msg').value.trim();
                if (!msg) {
                    alert('Please enter a message.');
                    return;
                }
                var phone = '252614912016';
                var url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(msg);
                window.open(url, '_blank');
            }
        </script>