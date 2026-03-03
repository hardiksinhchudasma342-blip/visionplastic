<?php
$page_id = 5;
include "header.php";
$slug = $_GET['bid'];
$blog_query = $cn->selectdb("SELECT * FROM `tbl_blog` WHERE slug='$slug'");
if ($cn->numRows($blog_query) > 0) {
    $blog = $cn->fetchAssoc($blog_query);
}
?>

<main id="primary" class="site-main">
    <div class="space-for-header"></div>

    <?php
    $breadcrumb_query = $cn->selectdb("SELECT page_name,image FROM `tbl_page` WHERE page_id=$page_id");
    if ($cn->numRows($breadcrumb_query) > 0) {
        $breadcrumb = $cn->fetchAssoc($breadcrumb_query);
    ?>
        <!-- start: Breadcrumb Section -->
        <section class="tj-page-header section-gap-x" data-bg-image="page/big_img/<?php echo $breadcrumb['image']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tj-page-header-content text-center">
                            <h1 class="tj-page-title"><?php echo $blog['blog_name']; ?></h1>
                            <div class="tj-page-link">
                                <span><i class="tji-home"></i></span>
                                <span>
                                    <a href="./">Home</a>
                                </span>
                                <span><i class="tji-arrow-right"></i></span>
                                <span>
                                    <span>Blog Detail</span>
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

    <!-- start: Blog Section -->
    <section class="tj-blog-section section-gap slidebar-stickiy-container">
        <div class="container">
            <div class="row row-gap-5">
                <div class="col-lg-7">
                    <div class="post-details-wrapper">
                        <div class="blog-images wow fadeInUp" data-wow-delay=".1s">
                            <img src="blog/big_img/<?php echo $blog['blog_image']; ?>" alt="<?php echo $blog['blog_image']; ?>">
                        </div>
                        <h2 class="title title-anim"><?php echo $blog['blog_name']; ?></h2>
                        <div class="blog-category-two wow fadeInUp" data-wow-delay=".3s">
                            <div class="category-item">
                                <?php
                                $owner_avatar_query = $cn->selectdb("SELECT image FROM `tbl_page` WHERE page_id=35");
                                if ($cn->numRows($owner_avatar_query) > 0) {
                                    $owner_avatar = $cn->fetchAssoc($owner_avatar_query);
                                ?>
                                    <div class="cate-images">
                                        <img src="page/big_img/<?php echo $owner_avatar['image'];; ?>" alt="<?php echo $owner_avatar['image']; ?>">
                                    </div>
                                <?php } ?>
                                <div class="cate-text">
                                    <span class="degination">Authored by</span>
                                    <h6 class="title"><?php echo $blog['price']; ?></h6>
                                </div>
                            </div>
                            <div class="category-item">
                                <div class="cate-icons">
                                    <i class="tji-calendar"></i>
                                </div>
                                <div class="cate-text">
                                    <span class="degination">Date Released</span>
                                    <h6 class="text"><?php echo date("d F Y", strtotime($blog['bdate'])); ?></h6>
                                </div>
                            </div>
                        </div>
                        <div class="blog-text">
                            <?php echo $blog['description']; ?>
                        </div>
                        <div class="tj-tags-post wow fadeInUp" data-wow-delay=".3s">
                            <div class="tagcloud">
                                <span>Tags:</span>
                                <?php
                                $tags = array_filter(explode(",", $blog['blog_video']));
                                foreach ($tags as $tag) {
                                ?>
                                    <a href="Blogs/?tag=<?php echo $tag; ?>"><?php echo $tag; ?></a>
                                <?php } ?>
                            </div>
                            <?php
                            $blog_social_query = $cn->selectdb("SELECT icon_name,link_url FROM `tbl_socialmedia` ORDER BY recordListingID");
                            if ($cn->numRows($blog_social_query) > 0) {
                            ?>
                                <div class="post-share">
                                    <ul>
                                        <li> Share:</li>
                                        <?php while ($blog_social = $cn->fetchAssoc($blog_social_query)) { ?>
                                            <li><a href="<?php echo $blog_social['link_url']; ?>" target="_blank"><i
                                                        class="fa-brands <?php echo $blog_social['icon_name']; ?>"></i></a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="tj-main-sidebar slidebar-stickiy">
                        <?php
                        $related_blog_query = $cn->selectdb("SELECT slug,blog_name,bdate,blog_image FROM `tbl_blog` WHERE slug!='$slug' ORDER BY recordListingID LIMIT 5");
                        if ($cn->numRows($related_blog_query) > 0) {
                        ?>
                            <div class="tj-sidebar-widget tj-recent-posts wow fadeInUp" data-wow-delay=".3s">
                                <?php
                                $category_title_query = $cn->selectdb("SELECT page_name FROM `tbl_page` WHERE page_id=32");
                                if ($cn->numRows($category_title_query) > 0) {
                                    $category_title = $cn->fetchAssoc($category_title_query);
                                ?>
                                    <h4 class="widget-title"><?php echo $category_title['page_name']; ?></h4>
                                <?php } ?>
                                <ul>
                                    <?php while ($related_blog = $cn->fetchAssoc($related_blog_query)) { ?>
                                        <li>
                                            <div class="post-thumb">
                                                <a href="Blog_Details/<?php echo $related_blog['slug']; ?>/"> <img src="blog/big_img/<?php echo $related_blog['blog_image']; ?>" alt="Blog"></a>
                                            </div>
                                            <div class="post-content">
                                                <h6 class="post-title">
                                                    <a href="Blog_Details/<?php echo $related_blog['slug']; ?>/"><?php echo $related_blog['blog_name']; ?></a>
                                                </h6>
                                                <div class="blog-meta">
                                                    <ul>
                                                        <li><?php echo date("d m Y", strtotime($related_blog['bdate'])); ?></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>
                        <?php
                        $blog_category_query = $cn->selectdb("SELECT cat_name,slug,COUNT(*) AS count FROM `tbl_blogcategory` GROUP BY cat_name ORDER BY recordListingID;");
                        if ($cn->numRows($blog_category_query)) {
                        ?>
                            <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                                <?php
                                $category_title_query = $cn->selectdb("SELECT page_name FROM `tbl_page` WHERE page_id=33");
                                if ($cn->numRows($category_title_query) > 0) {
                                    $category_title = $cn->fetchAssoc($category_title_query);
                                ?>
                                    <h4 class="widget-title"><?php echo $category_title['page_name']; ?></h4>
                                <?php } ?>
                                <ul>
                                    <?php while ($category = $cn->fetchAssoc($blog_category_query)) { ?>
                                        <li><a href="Blogs/?category=<?php echo $category['slug']; ?>"><?php echo $category['cat_name']; ?><span class="number">(<?php echo $category['count']; ?>)</span></a></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>
                        <?php
                        $tag_query = $cn->selectdb("SELECT page_name,page_desc FROM `tbl_page` WHERE page_id=34");
                        if ($cn->numRows($tag_query) > 0) {
                            $tag = $cn->fetchAssoc($tag_query);
                            $tags = array_filter(explode(",", strip_tags($tag['page_desc'])));
                        ?>
                            <div class="tj-sidebar-widget widget-tag-cloud wow fadeInUp" data-wow-delay=".7s">
                                <h4 class="widget-title"><?php echo $tag['page_name']; ?></h4>
                                <nav>
                                    <div class="tagcloud">
                                        <?php foreach ($tags as $btag) { ?>
                                            <a href="Blogs/?tag=<?php echo $btag; ?>"><?php echo $btag; ?></a>
                                        <?php } ?>
                                    </div>
                                </nav>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end: Blog Section -->

</main>

<?php include "footer.php" ?>
<style>
    .post-details-wrapper .title {
        font-size: 30px;
    }

    .blog-category-two .category-item {
        flex-wrap: nowrap;
    }

    @media only screen and (min-width: 1200px) and (max-width: 1399px) {
        .blog-category-two .category-item {
            padding: 25px 0px;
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
        document.querySelectorAll(".blog-text p, .blog-text ul, .blog-text ol, .blog-text h3, .blog-text h2, .blog-text h4, .blog-text h5, .blog-text h6,.blog-text img,.blog-text blockquote").forEach(el => {
            el.classList.add("wow", "fadeInUp");
            el.setAttribute("data-wow-delay", "0.3s");
        });
    }

    // Re-init WOW so newly added elements animate
    if (typeof WOW === "function") {
        new WOW().init();
    }
</script>