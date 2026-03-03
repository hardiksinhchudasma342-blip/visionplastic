<?php
$page_id = 38;
include 'connect.php';
$cn = new connect();
$cn->connectdb();

$sql = $cn->selectdb("SELECT * FROM `tbl_page` where page_id=$page_id");
if (mysqli_num_rows($sql) > 0) {
    $row1 = mysqli_fetch_assoc($sql);
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="<?php echo $row1['meta_tag_title']; ?>">
    <meta name="description" content="<?php echo $row1['meta_tag_description']; ?>">
    <meta name="keywords" content="<?php echo $row1['meta_tag_keywords']; ?>">
    <!-- Site Title -->
    <title><?php echo $row1['meta_tag_title']; ?></title>

    <?php
    $favicon_query = $cn->selectdb("SELECT * FROM `tbl_favicon` WHERE fav_id=1");
    if ($cn->numRows($favicon_query) > 0) {
        $favicon = $cn->fetchAssoc($favicon_query);
    ?>
        <!-- Place favicon.ico in the root directory -->
        <link rel="shortcut icon" type="image/x-icon" href="favicon/big_img/<?php echo $favicon['image_name']; ?>">
    <?php } ?>

    <?php $cn->setdomain(); ?>

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/font-awesome-pro.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/bexon-icons.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <link rel="stylesheet" href="assets/css/venobox.min.css">
    <link rel="stylesheet" href="assets/css/odometer-theme-default.css">
    <link rel="stylesheet" href="assets/css/meanmenu.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/shop.css">

    <style>
        .tj-error-content {
            max-width: 600px;
        }

        .tj-error-section {
            padding: 50px 0 20px;
        }

        @media only screen and (min-width: 1200px) and (max-width: 1399px) {
            .tj-error-content .error-title {
                font-size: 50px;
            }
        }
    </style>
</head>

<body>
    <div class="body-overlay"></div>

    <!-- Preloader Start -->
    <div class="tj-preloader is-loading">
        <div class="tj-preloader-inner">
            <div class="tj-preloader-ball-wrap">
                <div class="tj-preloader-ball-inner-wrap">
                    <div class="tj-preloader-ball-inner">
                        <div class="tj-preloader-ball"></div>
                    </div>
                    <div class="tj-preloader-ball-shadow"></div>
                </div>
                <div id="tj-weave-anim" class="tj-preloader-text">Loading...</div>
            </div>
        </div>
        <div class="tj-preloader-overlay"></div>
    </div>
    <!-- Preloader end -->

    <!-- back to top start -->
    <div id="tj-back-to-top"><span id="tj-back-to-top-percentage"></span></div>
    <!-- back to top end -->

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main id="primary" class="site-main">
                <?php
                $error_query = $cn->selectdb("SELECT page_name,page_desc,image FROM `tbl_page` WHERE page_id=38");
                if ($cn->numRows($error_query) > 0) {
                    $error = $cn->fetchAssoc($error_query);
                ?>
                    <!-- start: Team Section -->
                    <section class="tj-error-section">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="tj-error-wrap text-center">
                                        <div class="tj-error-content">
                                            <div class="error-img">
                                                <img src="page/big_img/<?php echo $error['image']; ?>" alt="<?php echo $error['image']; ?>">
                                            </div>
                                            <h2 class="error-title title-anim"><?php echo $error['page_name']; ?></h2>
                                            <div class="error-desc"><?php echo $error['page_desc']; ?></div>
                                            <a class="tj-primary-btn error-btn" href="./">
                                                <span class="btn-text"><span>Go to Home Page</span></span>
                                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- end: Team Section -->
                <?php } ?>

            </main>
        </div>
    </div>

    <!-- JS here -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/gsap.min.js"></script>
    <script src="assets/js/ScrollSmoother.js"></script>
    <script src="assets/js/gsap-scroll-to-plugin.min.js"></script>
    <script src="assets/js/gsap-scroll-trigger.min.js"></script>
    <script src="assets/js/gsap-split-text.min.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/odometer.min.js"></script>
    <script src="assets/js/venobox.min.js"></script>
    <script src="assets/js/appear.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/meanmenu.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>