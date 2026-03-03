<?php
$page_id = 3;
include "header.php";
$slug = $_GET['pid'];
$product_query = $cn->selectdb("SELECT * FROM `tbl_product` WHERE slug='$slug'");
if ($cn->numRows($product_query) > 0) {
    $product = $cn->fetchAssoc($product_query);
    $product_id = $product['product_id'];
    $multi_images = array_filter(explode(",", $product['multi_images']));
}
?>

<main id="primary" class="site-main">
    <div class="space-for-header"></div>

    <?php
    $breadcrumb_query = $cn->selectdb("SELECT image,page_name FROM `tbl_page` WHERE page_id='$page_id'");
    if ($cn->numRows($breadcrumb_query) > 0) {
        $breadcrumb = $cn->fetchAssoc($breadcrumb_query);
    ?>
        <!-- start: Breadcrumb Section -->
        <section class="tj-page-header section-gap-x" data-bg-image="page/big_img/<?php echo $breadcrumb['image']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tj-page-header-content text-center">
                            <h1 class="tj-page-title"><?php echo $product['product_name']; ?></h1>
                            <div class="tj-page-link">
                                <span><i class="tji-home"></i></span>
                                <span>
                                    <a href="./">Home</a>
                                </span>
                                <span><i class="tji-arrow-right"></i></span>
                                <span>
                                    <span>Product Detail</span>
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

    <?php if (!empty($product)) { ?>
        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container">
            <div class="container">
                <div class="row row-gap-5">
                    <div class="col-lg-8">
                        <div class="post-details-wrapper">
                            <div class="blog-images wow fadeInUp" data-wow-delay=".1s">
                                <img src="product/big_img/<?php echo $product['product_image5']; ?>" alt="<?php echo $product['product_image5']; ?>">
                            </div>
                            <h2 class="title title-anim"><?php echo $product['product_name']; ?></h2>
                            <div class="blog-text">
                                <?php echo $product['description']; ?>
                                <?php if (count($multi_images) > 1) { ?>
                                    <div class="images-wrap">
                                        <?php
                                        $gallery_count = 0;
                                        $product_gallery_query = $cn->selectdb("SELECT small_desc,extra_desc FROM `tbl_prdaddmore` WHERE product_id=$product_id AND title LIKE '%Gallery Details%'");
                                        if ($cn->numRows($product_gallery_query) > 0) {
                                            $product_gallery = $cn->fetchAssoc($product_gallery_query);
                                            $gallery_count = 0;
                                        ?>
                                            <h3 style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;"><?php echo strip_tags($product_gallery['small_desc']); ?></h3>
                                            <?php echo $product_gallery['extra_desc']; ?>
                                        <?php } ?>
                                        <div class="row">
                                            <?php foreach ($multi_images as $img) { ?>
                                                <?php if ($gallery_count == 0) { ?>
                                                    <div class="col-sm-12">
                                                        <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                                                            <a class="gallery" data-gall="gallery"
                                                                href="productf/big_img/<?php echo $img; ?>"><img
                                                                    src="productf/big_img/<?php echo $img; ?>" alt="<?php echo $img; ?>"></a>
                                                        </div>
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="col-sm-6">
                                                        <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                                                            <a class="gallery" data-gall="gallery"
                                                                href="productf/big_img/<?php echo $img; ?>"><img
                                                                    src="productf/big_img/<?php echo $img; ?>" alt="<?php echo $img; ?>"></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            <?php
                                                $gallery_count++;
                                            }
                                            ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="tj-main-sidebar slidebar-stickiy">
                            <?php
                            $related_product_query = $cn->selectdb("SELECT banners,product_name FROM `tbl_product` WHERE slug!='$slug' ORDER BY recordListingID LIMIT 8");
                            if ($cn->numRows($related_product_query) > 0) {
                            ?>
                                <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".1s">
                                    <?php
                                    $related_title_query = $cn->selectdb("SELECT page_name FROM `tbl_page` WHERE page_id=30");
                                    if ($cn->numRows($related_title_query) > 0) {
                                        $related_title = $cn->fetchAssoc($related_title_query);
                                    ?>
                                        <h4 class="widget-title"><?php echo $related_title['page_name']; ?></h4>
                                    <?php } ?>
                                    <?php while ($related_product = $cn->fetchAssoc($related_product_query)) { ?>
                                        <div class="infos-item">
                                            <div class="project-icons">
                                                <img src="product/big_img/<?php echo $related_product['banners']; ?>" alt="<?php echo $related_product['banners']; ?>">
                                            </div>
                                            <div class="project-text">
                                                <h6 class="title"><?php echo $related_product['product_name']; ?></h6>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                            <?php
                            $product_contact_title_query = $cn->selectdb("SELECT image,slug,page_name FROM `tbl_page` WHERE page_id=31");
                            if ($cn->numRows($product_contact_title_query) > 0) {
                                $product_contact_title = $cn->fetchAssoc($product_contact_title_query);
                            ?>
                                <div class="tj-sidebar-widget widget-feature-item wow fadeInUp" data-wow-delay=".3s">
                                    <div class="feature-box">
                                        <div class="feature-content">
                                            <h2 class="title"><?php echo $product_contact_title['page_name']; ?></h2>
                                            <span><?php echo $product_contact_title['slug']; ?></span>
                                            <?php
                                            $product_contact_no_query = $cn->selectdb("SELECT contact_no FROM `tbl_contact` WHERE con_id=1");
                                            if ($cn->numRows($product_contact_no_query) > 0) {
                                                $product_contact_no = $cn->fetchAssoc($product_contact_no_query);
                                                $contacts = array_filter(explode(",", $product_contact_no['contact_no']));
                                                foreach ($contacts as $contact) {
                                            ?>
                                                    <a class="read-more feature-contact" href="tel:<?php echo str_replace(" ", "", $contact); ?>">
                                                        <i class="tji-phone-3"></i>
                                                        <span><?php echo $contact; ?></span>
                                                    </a>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                        <div class="feature-images">
                                            <img src="page/big_img/<?php echo $product_contact_title['image']; ?>" alt="<?php echo $product_contact_title['image']; ?>">
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Blog Section -->
    <?php } ?>

</main>

<?php include "footer.php" ?>
<style>
    .blog-text p,
    .blog-text ul,
    .blog-text ol,
    .blog-text h3,
    .blog-text h2,
    .blog-text h4,
    .blog-text h5,
    .blog-text h6 {
        visibility: visible;
        animation-delay: 0.3s;
        animation-name: fadeInUp;
    }

    .wow {
        visibility: hidden;
    }

    .infos-item .project-icons {
        width: 60px;
        height: 60px;
    }

    .project-text {
        display: flex;
        align-items: center;
    }

    @media only screen and (min-width: 1200px) and (max-width: 1399px),
    only screen and (min-width: 992px) and (max-width: 1199px) {
        .infos-item .project-text .title {
            font-size: 18px;
        }
    }

    @media only screen and (min-width: 1200px) and (max-width: 1399px) {
        .widget-feature-item .feature-box .feature-content .title {
            font-size: 35px;
        }
    }
</style>
<script>
    let productSection = document.querySelectorAll(".tj-blog-section .blog-text ul li");
    productSection.forEach((item) => {
        let arrowSpan = document.createElement("span");
        let arrow = document.createElement("i");
        arrow.classList.add("tji-check");
        arrowSpan.appendChild(arrow);
        item.prepend(arrowSpan);
    });

    let blogText = document.querySelector(".blog-text");

    if (blogText.querySelector("p, ul, ol, h3, h2, h4, h5, h6")) {
        document.querySelectorAll(".blog-text p, .blog-text ul, .blog-text ol, .blog-text h3, .blog-text h2, .blog-text h4, .blog-text h5, .blog-text h6,.blog-text img").forEach(el => {
            el.classList.add("wow", "fadeInUp");
            el.setAttribute("data-wow-delay", "0.3s");
        });
    }

    // Re-init WOW so newly added elements animate
    if (typeof WOW === "function") {
        new WOW().init();
    }
</script>