<?php
$page_id = 4;
include "header.php";
?>

<main id="primary" class="site-main">
    <div class="space-for-header"></div>

    <?php
    $page_banner_query = $cn->selectdb("SELECT page_name,image FROM `tbl_page` WHERE page_id=$page_id");
    if ($cn->numRows($page_banner_query) > 0) {
        $page_banner = $cn->fetchAssoc($page_banner_query);
    ?>
        <!-- start: Breadcrumb Section -->
        <section class="tj-page-header section-gap-x" data-bg-image="page/big_img/<?php echo $page_banner['image']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tj-page-header-content text-center">
                            <h1 class="tj-page-title"><?php echo $page_banner["page_name"]; ?></h1>
                            <div class="tj-page-link">
                                <span><i class="tji-home"></i></span>
                                <span>
                                    <a href="./">Home</a>
                                </span>
                                <span><i class="tji-arrow-right"></i></span>
                                <span>
                                    <span><?php echo $page_banner["page_name"]; ?></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.jpg"></div>
        </section>
        <!-- end: Breadcrumb Section -->
    <?php } ?>

    <?php
    $hero_query = $cn->selectdb("SELECT * FROM `tbl_page` WHERE page_id=39");
    if ($cn->numRows($hero_query) > 0) {
        $hero = $cn->fetchAssoc($hero_query);
    ?>
        <!-- start: Banner Section -->
        <section class="tj-banner-section-2 h10-hero section-gap-x zoom-on-scroll-wrapper">
            <div class="container">
                <div class="row flex-column-reverse flex-lg-row">
                    <?php
                    $addmore_hero_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE title='upper left description' AND page_id=39 LIMIT 1");
                    if ($cn->numRows($addmore_hero_query) > 0) {
                        $addmore_hero = $cn->fetchAssoc($addmore_hero_query);
                    ?>
                        <div class="col-lg-4 col-xl-3">
                            <div class="h10-hero-award-wrapper">
                                <div class="h6-hero-history wow fadeInUp" data-wow-delay=".3s">
                                    <div class="h6-hero-history-title"></div>
                                    <p class="h6-hero-history-desc"><?php echo $addmore_hero['small_desc']; ?></p>
                                </div>
                                <div class="circle-text-wrap wow bounceInLeft" data-wow-delay=".5s">
                                    <span class="circle-text" data-bg-image="icon/big_img/<?php echo $addmore_hero['extra_icon']; ?>"></span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="col-lg-8 col-xl-9">
                        <div class="banner-content-2">
                            <h1 class="banner-title text-anim"><?php echo $hero['page_name']; ?> <i class="tji-curve-arrow wow fadeInRight" data-wow-delay=".7s"></i>
                            </h1>
                            <div class="banner-desc-area wow fadeInUp" data-wow-delay=".7s">
                                <a class="tj-primary-btn" href="<?php echo $hero['slug']; ?>">
                                    <span class="btn-text"><span><?php echo $hero['meta_tag_title']; ?></span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                </a>
                                <div class="banner-desc"><?php echo $hero['page_desc']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid gap-0">
                <div class="row">
                    <div class="col-12">
                        <div class="h10-hero-banner zoom-on-scroll">
                            <div class="h10-hero-banner-img h10-hero-banner-video">
                                <img src="page/big_img/<?php echo $hero['image']; ?>" alt="<?php echo $hero['image']; ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-shape-1">
                <img src="assets/images/shape/pattern-2.svg" alt="pattern-2.svg">
            </div>
            <div class="bg-shape-2">
                <img src="assets/images/shape/pattern-3.svg" alt="pattern-3.svg">
            </div>
        </section>
        <!-- end: Banner Section -->
    <?php  } ?>

    <?php
    $commitment_query = $cn->selectdb("SELECT * FROM `tbl_page` WHERE page_id=41");
    if ($cn->numRows($commitment_query) > 0) {
        $commitment = $cn->fetchAssoc($commitment_query);
        $fullcommitment = array_filter(explode(" ", $commitment['page_name']));
        $firstcommitment = implode(" ", array_slice($fullcommitment, 0, -2));
        $lastcommitment = implode(" ", array_slice($fullcommitment, -2));
    ?>
        <!-- start: About Section -->
        <section class="tj-about-section section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 order-lg-1 order-2">
                        <div class="about-img-area wow fadeInLeft" data-wow-delay=".2s">
                            <div class="about-img overflow-hidden">
                                <img data-speed="0.8" src="page/big_img/<?php echo $commitment['image']; ?>" alt="<?php echo $commitment['image']; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 order-lg-2 order-1">
                        <div class="about-content-area style-1 wow fadeInLeft" data-wow-delay=".2s">
                            <div class="sec-heading">
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $commitment['slug']; ?></span>
                                <h2 class="sec-title title-anim mb-4"><?php echo $firstcommitment; ?> <span><?php echo $lastcommitment; ?></span></h2>
                                <?php echo $commitment['page_desc']; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: About Section -->
    <?php } ?>

    <?php
    $process_title_query = $cn->selectdb("SELECT slug,page_name FROM `tbl_page` WHERE page_id=40");
    if ($cn->numRows($process_title_query) > 0) {
        $process_title = $cn->fetchAssoc($process_title_query);
    ?>
        <!-- start: Service Section -->
        <section class="tj-service-section service-2 section-gap section-gap-x slidebar-stickiy-container">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="content-wrap  slidebar-stickiy">
                            <div class="sec-heading style-2">
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><?php echo $process_title['slug']; ?></span>
                                <h2 class="sec-title text-white text-anim"><?php echo $process_title['page_name']; ?></span>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <?php
                    $process_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE page_id=40 ORDER BY title");
                    if ($cn->numRows($process_query) > 0) {
                    ?>
                        <div class="col-lg-8">
                            <div class="service-wrapper-2">
                                <?php while ($process = $cn->fetchAssoc($process_query)) { ?>
                                    <div class="service-item-wrapper tj-fadein-right-on-scroll">
                                        <div class="service-item style-2 ">
                                            <div class="title-area">
                                                <div class="service-icon">
                                                    <img src="icon/big_img/<?php echo $process['extra_icon']; ?>" alt="<?php echo $process['extra_icon']; ?>">
                                                </div>
                                                <h4 class="title"><?php echo strip_tags($process['small_desc']); ?></h4>
                                            </div>
                                            <div class="service-content">
                                                <p class="desc"><?php echo strip_tags($process['extra_desc']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                            </div>
                        </div>
                </div>
            </div>
            <div class="bg-shape-1">
                <img src="assets/images/shape/pattern-2.svg" alt="pattern-2.svg">
            </div>
            <div class="bg-shape-2">
                <img src="assets/images/shape/pattern-3.svg" alt="pattern-3.svg">
            </div>
        </section>
        <!-- end: Service Section -->
    <?php } ?>

    <?php
    $commitment_query2 = $cn->selectdb("SELECT * FROM `tbl_page` WHERE page_id=42");
    if ($cn->numRows($commitment_query2) > 0) {
        $commitment2 = $cn->fetchAssoc($commitment_query2);
        $fullcommitment2 = array_filter(explode(" ", $commitment2['page_name']));
        $firstcommitment2 = implode(" ", array_slice($fullcommitment2, 0, -2));
        $lastcommitment2 = implode(" ", array_slice($fullcommitment2, -2));
    ?>
        <!-- start: About Section -->
        <section class="tj-about-section section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 order-lg-1 order-1">
                        <div class="about-content-area style-1 wow fadeInLeft" data-wow-delay=".2s">
                            <div class="sec-heading">
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $commitment['slug']; ?></span>
                                <h2 class="sec-title title-anim mb-4"><?php echo $firstcommitment2; ?> <span><?php echo $lastcommitment2; ?></span></h2>
                                <?php echo $commitment2['page_desc']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 order-lg-2 order-2">
                        <div class="about-img-area wow fadeInLeft" data-wow-delay=".2s">
                            <div class="about-img overflow-hidden">
                                <img data-speed="0.8" src="page/big_img/<?php echo $commitment2['image']; ?>" alt="<?php echo $commitment2['image']; ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: About Section -->
    <?php } ?>

</main>

<?php include "footer.php" ?>
<style>
    .h10-hero-award-wrapper .circle-text-wrap .circle-text {
        width: 170px;
        height: 185px;
    }

    .h10-hero-banner-img img {
        width: 100%;
    }
</style>