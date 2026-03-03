<?php
$uri = $_SERVER['REQUEST_URI'];  // /vision-plastic/About_Us/
$path = trim($uri, '/'); // vision-plastic/About_Us
$segments = explode('/', $path);

// If only 1 segment → home page
if (count($segments) == 2) {
    // HOME PAGE
    $first_header_class = "";
    $second_header_class = "header-duplicate";
} else {
    // INNER PAGES
    $first_header_class = "header-duplicate";
    $second_header_class = "";
}

include 'connect.php';
$cn = new connect();
$cn->connectdb();

$sql = $cn->selectdb("SELECT * FROM `tbl_page` where page_id=$page_id");
if (mysqli_num_rows($sql) > 0) {
    $row1 = mysqli_fetch_assoc($sql);
}
if (isset($_GET['doctid'])) {
    $sql = $cn->selectdb("SELECT meta_tag_title,meta_tag_description,meta_tag_keywords FROM tbl_teamcategory where slug='" . $_GET['doctid'] . "'");
    if (mysqli_num_rows($sql) > 0) {
        $row1 = mysqli_fetch_assoc($sql);
    }
}
if (isset($_GET['bid'])) {
    $sql = $cn->selectdb("SELECT meta_tag_title,meta_tag_description,meta_tag_keywords FROM tbl_blog where slug='" . $_GET['bid'] . "'");
    if (mysqli_num_rows($sql) > 0) {
        $row1 = mysqli_fetch_assoc($sql);
    }
}
if (isset($_GET['dtid'])) {
    $sql = $cn->selectdb("SELECT meta_tag_title,meta_tag_description,meta_tag_keywords FROM tbl_team where slug='" . $_GET['dtid'] . "'");
    if (mysqli_num_rows($sql) > 0) {
        $row1 = mysqli_fetch_assoc($sql);
    }
}
if (isset($_GET['gid'])) {
    $sql = $cn->selectdb("SELECT meta_tag_title,meta_tag_description,meta_tag_keywords FROM tbl_gallery where slug='" . $_GET['gid'] . "'");
    if (mysqli_num_rows($sql) > 0) {
        $row1 = mysqli_fetch_assoc($sql);
    }
}
if (isset($_GET['cid'])) {
    $sql = $cn->selectdb("SELECT meta_tag_title,meta_tag_description,meta_tag_keywords FROM tbl_category where slug='" . $_GET['cid'] . "'");
    if (mysqli_num_rows($sql) > 0) {
        $row1 = mysqli_fetch_assoc($sql);
    }
}
if (isset($_GET['pid'])) {
    $sql = $cn->selectdb("SELECT meta_tag_title,meta_tag_description,meta_tag_keywords FROM tbl_product where slug='" . $_GET['pid'] . "'");
    if (mysqli_num_rows($sql) > 0) {
        $row1 = mysqli_fetch_assoc($sql);
    }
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
        .sub-menu.mega-menu-service {
            height: 100vh;
            overflow-y: auto;
            /* ✅ enable vertical scrolling */
            overflow-x: hidden;
            scrollbar-width: thin;
            /* Firefox */
        }

        .sub-menu.mega-menu-service::-webkit-scrollbar {
            width: 5px;
        }

        .sub-menu.mega-menu-service::-webkit-scrollbar-button {
            display: none;
        }

        @media screen and (max-width:915px) {
            .sub-menu.mega-menu-service {
                height: auto;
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

    <!-- start: Search Popup -->
    <div class="search-popup-overlay"></div>
    <!-- end: Search Popup -->

    <!-- start: Hamburger Menu -->
    <div class="hamburger-area d-lg-none">
        <div class="hamburger_bg"></div>
        <div class="hamburger_wrapper">
            <div class="hamburger_inner">
                <div class="hamburger_top d-flex align-items-center justify-content-between">
                    <?php
                    $hamburger_logo_query = $cn->selectdb("SELECT image_name FROM `tbl_logo` WHERE logo_id=1");
                    if ($cn->numRows($hamburger_logo_query) > 0) {
                        $hamburger_logo = $cn->fetchAssoc($hamburger_logo_query);
                    ?>
                        <div class="hamburger_logo">
                            <a href="./" class="mobile_logo">
                                <img src="logo/big_img/<?php echo $hamburger_logo['image_name']; ?>" alt="<?php echo $hamburger_logo['image_name']; ?>">
                            </a>
                        </div>
                    <?php } ?>
                    <div class="hamburger_close">
                        <button class="hamburger_close_btn"><i class="fa-thin fa-times"></i></button>
                    </div>
                </div>
                <div class="hamburger_menu">
                    <div class="mobile_menu"></div>
                </div>
                <?php
                $contact_query = $cn->selectdb("SELECT * FROM `tbl_contact` WHERE con_id=1");
                if ($cn->numRows($contact_query) > 0) {
                    $contact = $cn->fetchAssoc($contact_query);
                    $contact_nos = array_filter(explode(",", $contact['contact_no']));
                    $emails = array_filter(explode(",", $contact['email']));
                ?>
                    <div class="hamburger-infos">
                        <h5 class="hamburger-title">Contact Info</h5>
                        <div class="contact-info">
                            <div class="contact-item">
                                <span class="subtitle">Phone</span>
                                <?php foreach ($contact_nos as $contact_no) { ?>
                                    <a class="contact-link" href="tel:<?php echo str_replace(" ", "", $contact_no); ?>"><?php echo $contact_no; ?></a>
                                <?php } ?>
                            </div>
                            <div class="contact-item">
                                <span class="subtitle">Email</span>
                                <?php foreach ($emails as $email) { ?>
                                    <a class="contact-link" href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                                <?php } ?>
                            </div>
                            <div class="contact-item">
                                <span class="subtitle">Location</span>
                                <a class="contact-link" href="<?php echo $contact['meta_tag_title']; ?>"><?php echo strip_tags($contact['meta_tag_title']); ?></a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <?php
            $socialmedia_query = $cn->selectdb("SELECT * FROM `tbl_socialmedia` ORDER BY recordListingID");
            if ($cn->numRows($socialmedia_query) > 0) {
            ?>
                <div class="hamburger-socials">
                    <h5 class="hamburger-title">Follow Us</h5>
                    <div class="social-links style-3">
                        <ul>
                            <?php while ($socialmedia = $cn->fetchAssoc($socialmedia_query)) { ?>
                                <li><a href="<?php echo $socialmedia['link_url']; ?>" target="_blank"><i class="fa-brands <?php echo $socialmedia['icon_name']; ?>"></i></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <!-- end: Hamburger Menu -->

    <!-- start: Header Area -->
    <header class="header-area header-1 h8-header header-absolute section-gap-x <?php echo $first_header_class; ?>">
        <div class="h8-header-mainmenu-bg-shape">
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="header-wrapper">
                        <?php
                        $logo_query = $cn->selectdb("SELECT * FROM `tbl_logo` WHERE logo_id=1");
                        if ($cn->numRows($logo_query) > 0) {
                            $logo = $cn->fetchAssoc($logo_query);
                        ?>
                            <!-- site logo -->
                            <div class="site_logo">
                                <a class="logo" href="./"><img src="logo/big_img/<?php echo $logo['image_name']; ?>" alt="<?php echo $logo['image_name']; ?>"></a>
                            </div>
                        <?php } ?>

                        <!-- navigation -->
                        <div class="menu-area d-none d-lg-inline-flex align-items-center">
                            <nav id="mobile-menu" class="mainmenu">
                                <ul>
                                    <li class="<?php echo $page_id == 1 ? 'current-menu-ancestor' : ''; ?>"><a href="./">Home</a></li>
                                    <li class="has-dropdown <?php echo $page_id == 2 ? 'current-menu-ancestor' : ''; ?>"><a href="About_Us/">About Us</a>
                                        <ul class="sub-menu">
                                            <li><a href="About_Us#history" class="scroll-link" data-target="history">History</a></li>
                                            <li><a href="About_Us#mission-and-vision" class="scroll-link" data-target="mission-and-vision">Mission & Vision</a></li>
                                            <li><a href="About_Us#values" class="scroll-link" data-target="values">Values</a></li>
                                            <li><a href="About_Us#leadership" class="scroll-link" data-target="leadership">Leadership</a></li>
                                        </ul>
                                    </li>
                                    <li class="has-dropdown <?php echo $page_id == 3 ? 'current-menu-ancestor' : ''; ?>"><a href="Products/">Products</a>
                                        <?php
                                        $menu_products_query = $cn->selectdb("SELECT banners,product_name,slug FROM `tbl_product` ORDER BY recordListingID");
                                        if ($cn->numRows($menu_products_query) > 0) {
                                        ?>
                                            <ul class="sub-menu mega-menu-service">
                                                <?php while ($menu_products = $cn->fetchAssoc($menu_products_query)) { ?>
                                                    <li>
                                                        <a class="mega-menu-service-single" href="Product_Details/<?php echo $menu_products['slug']; ?>/">
                                                            <span class="mega-menu-service-icon">
                                                                <img src="product/big_img/<?php echo $menu_products['banners']; ?>" alt="<?php echo $menu_products['banners']; ?>">
                                                            </span>
                                                            <span class="mega-menu-service-title"><?php echo $menu_products['product_name']; ?></span>
                                                            <span class="mega-menu-service-nav"><i class="tji-arrow-right-long"></i>
                                                                <i class="tji-arrow-right-long"></i>
                                                            </span>
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>
                                    </li>
                                    <li class="<?php echo $page_id == 4 ? 'current-menu-ancestor' : ''; ?>"><a href="Sustainability/">Sustainability</a></li>
                                    <li class="<?php echo $page_id == 5 ? 'current-menu-ancestor' : ''; ?>"><a href="Blogs/">Blog</a></li>
                                    <li class="<?php echo $page_id == 6 ? 'current-menu-ancestor' : ''; ?>"><a href="Careers/">Career</a></li>
                                    <li class="<?php echo $page_id == 7 ? 'current-menu-ancestor' : ''; ?>"><a href="Contact_Us/">Contact Us</a></li>
                                </ul>
                            </nav>
                        </div>

                        <!-- header right info -->
                        <div class="header-right-item d-none d-lg-inline-flex">
                            <div class="header-button">
                                <a class="tj-primary-btn" href="Contact_Us/">
                                    <span class="btn-text"><span>Let’s Talk</span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                </a>
                            </div>

                        </div>

                        <!-- menu bar -->
                        <div class="menu_bar mobile_menu_bar d-lg-none">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- end: Header Area -->

    <!-- start: Header Area -->
    <header class="header-area header-1 h8-header header-sticky section-gap-x <?php echo $second_header_class; ?>">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="header-wrapper">
                        <?php
                        $logo_query = $cn->selectdb("SELECT * FROM `tbl_logo` WHERE logo_id=1");
                        if ($cn->numRows($logo_query) > 0) {
                            $logo = $cn->fetchAssoc($logo_query);
                        ?>
                            <!-- site logo -->
                            <div class="site_logo">
                                <a class="logo" href="./"><img src="logo/big_img/<?php echo $logo['image_name']; ?>" alt="<?php echo $logo['image_name']; ?>"></a>
                            </div>
                        <?php } ?>

                        <!-- navigation -->
                        <div class="menu-area d-none d-lg-inline-flex align-items-center">
                            <nav class="mainmenu">
                                <ul>
                                    <li class="<?php echo $page_id == 1 ? 'current-menu-ancestor' : ''; ?>"><a href="./">Home</a></li>
                                    <li class="has-dropdown <?php echo $page_id == 2 ? 'current-menu-ancestor' : ''; ?>"><a href="About_Us/">About Us</a>
                                        <ul class="sub-menu">
                                            <li><a href="About_Us#history" class="scroll-link" data-target="history">History</a></li>
                                            <li><a href="About_Us#mission-and-vision" class="scroll-link" data-target="mission-and-vision">Mission & Vision</a></li>
                                            <li><a href="About_Us#values" class="scroll-link" data-target="values">Values</a></li>
                                            <li><a href="About_Us#leadership" class="scroll-link" data-target="leadership">Leadership</a></li>
                                        </ul>
                                    </li>
                                    <li class="has-dropdown <?php echo $page_id == 3 ? 'current-menu-ancestor' : ''; ?>"><a href="Products/">Products</a>
                                        <?php
                                        $menu_products_query = $cn->selectdb("SELECT banners,product_name,slug FROM `tbl_product` ORDER BY recordListingID");
                                        if ($cn->numRows($menu_products_query) > 0) {
                                        ?>
                                            <ul class="sub-menu  mega-menu-service">
                                                <?php while ($menu_products = $cn->fetchAssoc($menu_products_query)) { ?>
                                                    <li>
                                                        <a class="mega-menu-service-single" href="Product_Details/<?php echo $menu_products['slug']; ?>/">
                                                            <span class="mega-menu-service-icon">
                                                                <img src="product/big_img/<?php echo $menu_products['banners']; ?>" alt="<?php echo $menu_products['banners']; ?>">
                                                            </span>
                                                            <span class="mega-menu-service-title"><?php echo $menu_products['product_name']; ?></span>
                                                            <span class="mega-menu-service-nav"><i class="tji-arrow-right-long"></i>
                                                                <i class="tji-arrow-right-long"></i>
                                                            </span>
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>
                                    </li>
                                    <li class="<?php echo $page_id == 4 ? 'current-menu-ancestor' : ''; ?>"><a href="Sustainability/">Sustainability</a></li>
                                    <li class="<?php echo $page_id == 5 ? 'current-menu-ancestor' : ''; ?>"><a href="Blogs/">Blog</a></li>
                                    <li class="<?php echo $page_id == 6 ? 'current-menu-ancestor' : ''; ?>"><a href="Careers/">Career</a></li>
                                </ul>
                            </nav>
                        </div>
                        <!-- header right info -->
                        <div class="header-right-item d-none d-lg-inline-flex">
                            <div class="header-button">
                                <a class="tj-primary-btn" href="Contact_Us/">
                                    <span class="btn-text"><span>Let’s Talk</span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                </a>
                            </div>
                        </div>
                        <!-- menu bar -->
                        <div class="menu_bar mobile_menu_bar d-lg-none">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Popup -->
        <div class="search_popup">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-8">
                        <div class="tj_search_wrapper">
                            <div class="search_form">
                                <form action="search.php" method="post">
                                    <div class="search_input">
                                        <div class="search-box">
                                            <input class="search-form-input" type="text" placeholder="Type Words and Hit Enter" required>
                                            <button type="submit">
                                                <i class="tji-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- end: Header Area -->

    <div id="smooth-wrapper">
        <div id="smooth-content">