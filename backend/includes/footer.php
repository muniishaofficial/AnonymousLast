<!-- Footer -->
<footer class="footer">

    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-6">

                    <!-- Footer Widget -->
                    <div class="footer-widget footer-about">
                        <div class="footer-logo">
                            <img src="assets/img/footerlogo.png" alt="logo" style="width: 200px; height: auto;">
                        </div>
                        <div class="footer-about-content">
                            <p><?= $dict['support_features'] ?></p>
                            <div class="social-icon">
                                <ul>
                                    <li>
                                        <a href="https://www.facebook.com/just/" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="https://x.com/i/flow/login?redirect_after_login=%2Fjust_UNIVERSITY"
                                            target="_blank"><i class="fab fa-twitter"></i></a>
                                    </li>

                                    <li>
                                        <a href="https://www.instagram.com/just/" target="_blank"><i
                                                class="fab fa-instagram"></i></a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /Footer Widget -->

                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Footer Widget -->
                    <div class="footer-widget footer-menu">
                        <h2 class="footer-title"><?= $dict['for_users'] ?></h2>
                        <ul>
                            <?php if (!isset($_SESSION['is_moderator']) || !$_SESSION['is_moderator']): ?>
                                <li><a href="posts.php"><i class="fas fa-angle-double-right"></i>
                                        <?= $dict['posts'] ?></a></li>
                                <li><a href="posts.php"><i class="fas fa-angle-double-right"></i>
                                        <?= $dict['search_posts'] ?></a></li>
                            <?php endif; ?>
                            <li><a href="counseling.php"><i class="fas fa-angle-double-right"></i>
                                    <?= $dict['counseling'] ?></a></li>
                            <li><a href="counseling.php"><i class="fas fa-angle-double-right"></i>
                                    <?= $dict['categories'] ?></a></li>


                        </ul>
                    </div>
                    <!-- /Footer Widget -->
                </div>
                <div class="col-lg-3 col-md-6">
                    <!-- Footer Widget -->
                    <div class="footer-widget footer-menu">
                        <h2 class="footer-title"><?= $dict['for_admins'] ?></h2>
                        <ul>

                            <?php if (isset($_SESSION['admin_id'])): ?>
                                <li><a href="server/admin/"><i class="fas fa-angle-double-right"></i>
                                        <?= $dict['admin_dashboard'] ?></a>
                                </li>

                            <?php else: ?>
                                <li><a href="server/"><i class="fas fa-angle-double-right"></i>
                                        <?= $dict['admin_login'] ?></a></li>
                            <?php endif; ?>
                            </li>
                        </ul>
                    </div>
                    <!-- /Footer Widget -->
                </div>




                <div class="col-lg-3 col-md-6">

                    <!-- Footer Widget -->
                    <div class="footer-widget footer-contact">
                        <h2 class="footer-title"><?= $dict['jamhuriya_university'] ?></h2>
                        <div class="footer-contact-info">
                            <div class="footer-address">
                                <span><i class="fas fa-map-marker-alt"></i></span>
                                <p> Mogadishu, Somalia </p>
                            </div>
                            <p>
                                <i class="fas fa-users"></i>
                                <?= $dict['group'] ?>
                            </p>

                        </div>
                    </div>
                    <!-- /Footer Widget -->

                </div>

            </div>
        </div>
    </div>
    <!-- /Footer Top -->

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container-fluid">

            <!-- Copyright -->
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 col-lg-6">
                        <div class="copyright-text">
                            <p class="mb-0"><a href="">Anony App</a></p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">

                        <!-- Copyright Menu -->
                        <!-- <div class="copyright-menu">
                            <ul class="policy-menu">
                                <li><a href="term-condition.php"><?= $dict['terms_conditions'] ?></a></li>
                                <li><a href="term-condition.php"><?= $dict['policy'] ?></a></li>
                            </ul>
                        </div> -->
                        <!-- /Copyright Menu -->

                    </div>
                </div>
            </div>
            <!-- /Copyright -->

        </div>
    </div>
    <!-- /Footer Bottom -->

</footer>
<!-- /Footer -->

</div>
<!-- /Main Wrapper -->

<!-- jQuery -->
<script src="assets/js/jquery.min.js"></script>

<!-- Bootstrap Core JS -->
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

<!-- Slick JS -->
<script src="assets/js/slick.js"></script>

<!-- Custom JS -->
<script src="assets/js/script.js"></script>

</body>

<!-- doccure/  30 Nov 2019 04:11:53 GMT -->

</html>