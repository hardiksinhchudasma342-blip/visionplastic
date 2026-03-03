<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_id = 5;
include "header.php";
$blog_category = isset($_GET['category']) ? $_GET['category'] : '';
$blog_tags = isset($_GET['tag']) ? $_GET['tag'] : '';
?>

<main id="primary" class="site-main">
    <div class="space-for-header"></div>

    <?php
    if (isset($_GET['category']) && !empty($_GET['category'])) {
        $breadcrumb_blog_title_query = $cn->selectdb("SELECT cat_name FROM `tbl_blogcategory` WHERE slug='$blog_category'");
        if ($cn->numRows($breadcrumb_blog_title_query) > 0) {
            $breadcrumb_blog_title = $cn->fetchAssoc($breadcrumb_blog_title_query);
        }
    }
    $breadcrumb_query = $cn->selectdb("SELECT page_name,image FROM `tbl_page` WHERE page_id=$page_id");
    if ($cn->numRows($breadcrumb_query) > 0) {
        $breadcrumb = $cn->fetchAssoc($breadcrumb_query);
        $breadcrumb_title;
        if (isset($_GET['category']) && !empty($_GET['category'])) {
            $breadcrumb_title = $breadcrumb_blog_title['cat_name'];
        } elseif (isset($_GET['tag']) && !empty($_GET['tag'])) {
            $breadcrumb_title = $_GET['tag'];
        } else {
            $breadcrumb_title = $breadcrumb['page_name'];
        }
    ?>
        <!-- start: Breadcrumb Section -->
        <section class="tj-page-header section-gap-x" data-bg-image="page/big_img/<?php echo $breadcrumb['image']; ?>">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tj-page-header-content text-center">
                            <h1 class="tj-page-title"><?php echo $breadcrumb_title; ?></h1>
                            <div class="tj-page-link">
                                <span><i class="tji-home"></i></span>
                                <span>
                                    <a href="./">Home</a>
                                </span>
                                <span><i class="tji-arrow-right"></i></span>
                                <span>
                                    <span><?php echo $breadcrumb['page_name']; ?></span>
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
    $total_query = $cn->selectdb("SELECT COUNT(*) as total FROM `tbl_blog`");
    $total_row = $cn->fetchAssoc($total_query);
    $total_records = $total_row['total'];
    $records_per_page = 9;
    $total_pages = ceil($total_records / $records_per_page);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $records_per_page;

    if (isset($_GET['category']) && !empty($_GET['category'])) {
        $blog_query = $cn->selectdb("SELECT b.bdate,b.price,b.blog_image,b.blog_name,b.description,b.slug,b.cat_id,c.cat_id,c.cat_name FROM `tbl_blog` AS b JOIN `tbl_blogcategory` AS c ON b.cat_id=c.cat_id AND c.slug='$blog_category' ORDER BY b.recordListingID LIMIT $offset,$records_per_page");
    } elseif (isset($_GET['tag']) && !empty($_GET['tag'])) {
        $blog_query = $cn->selectdb("SELECT b.bdate,b.price,b.blog_image,b.blog_name,b.description,b.slug,b.cat_id,c.cat_id,c.cat_name FROM `tbl_blog` AS b JOIN `tbl_blogcategory` AS c ON b.cat_id=c.cat_id AND FIND_IN_SET('$blog_tags', blog_video) ORDER BY b.recordListingID LIMIT $offset,$records_per_page");
    } else {
        $blog_query = $cn->selectdb("SELECT b.bdate,b.price,b.blog_image,b.blog_name,b.description,b.slug,b.cat_id,c.cat_id,c.cat_name FROM `tbl_blog` AS b JOIN `tbl_blogcategory` AS c ON b.cat_id=c.cat_id ORDER BY b.recordListingID LIMIT $offset,$records_per_page");
    }
    if ($cn->numRows($blog_query) > 0) {
    ?>
        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container">
            <div class="container">
                <div class="row row-gap-5">
                    <div class="col-lg-7">
                        <div class="blog-post-wrapper">
                            <?php while ($blog = $cn->fetchAssoc($blog_query)) {
                                $month = date("M", strtotime($blog['bdate']));
                                $date = date("d", strtotime($blog['bdate']));
                            ?>
                                <article class="blog-item wow fadeInUp" data-wow-delay=".1s">
                                    <div class="blog-thumb">
                                        <a href="Blog_Details/<?php echo $blog['slug']; ?>/"><img src="blog/big_img/<?php echo $blog['blog_image']; ?>" alt="<?php echo $blog['blog_image']; ?>"></a>
                                        <div class="blog-date">
                                            <span class="date"><?php echo $date; ?></span>
                                            <span class="month"><?php echo $month; ?></span>
                                        </div>
                                    </div>
                                    <div class="blog-content">
                                        <div class="blog-meta">
                                            <span class="categories"><a href="Blogs/?category=<?php echo $blog['cat_name']; ?>"><?php echo $blog['cat_name']; ?></a></span>
                                            <span>By <a href="Blog_Details/<?php echo $blog['slug']; ?>/"><?php echo $blog['price']; ?></a></span>
                                        </div>
                                        <h3 class="title"><a href="Blog_Details/<?php echo $blog['slug']; ?>/"><?php echo $blog['blog_name']; ?></a></h3>
                                        <p class="desc"><?php echo substr($blog['description'], 0, 160); ?>...</p>
                                        <a class="text-btn" href="Blog_Details/<?php echo $blog['slug']; ?>/">
                                            <span class="btn-text"><span>Read More</span></span>
                                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                        </a>
                                    </div>
                                </article>
                            <?php } ?>
                            <?php
                            if ($total_records > $records_per_page) {
                            ?>
                                <div class="tj-pagination d-flex justify-content-center">
                                    <ul>
                                        <?php if ($page > 1) { ?>
                                            <li>
                                                <a class="prev page-numbers" href="Products/?page=<?php echo $page - 1; ?>"><i class="tji-arrow-left-long"></i></a>
                                            </li>
                                        <?php } ?>

                                        <?php
                                        for ($i = 1; $i <= $total_pages; $i++) {
                                            if ($i == $page) {
                                                echo '<li><span aria-current="page" class="page-numbers current">' . $i . '</span></li>';
                                            } else {
                                                echo '<li><a class="page-numbers" href="Products/?page=' . $i . '">' . $i . '</a></li>';
                                            }
                                        }
                                        ?>

                                        <?php if ($page < $total_pages) { ?>
                                            <li>
                                                <a class="next page-numbers" href="Products/?page=<?php echo $page + 1; ?>"><i class="tji-arrow-right-long"></i></a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tj-main-sidebar slidebar-stickiy">
                            <?php
                            $related_blog_query = $cn->selectdb("SELECT blog_name,blog_image,bdate,slug FROM `tbl_blog` ORDER BY recordListingID LIMIT 5");
                            if ($cn->numRows($related_blog_query) > 0) {
                            ?>
                                <div class="tj-sidebar-widget tj-recent-posts wow fadeInUp" data-wow-delay=".3s">
                                    <?php
                                    $related_title_query = $cn->selectdb("SELECT page_name FROM `tbl_page` WHERE page_id=32");
                                    if ($cn->numRows($related_title_query) > 0) {
                                        $related_title = $cn->fetchAssoc($related_title_query);
                                    ?>
                                        <h4 class="widget-title"><?php echo $related_title['page_name']; ?></h4>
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
                                                            <li><?php echo date("d M Y", strtotime($related_blog['bdate'])); ?></li>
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
    <?php } else { ?>
        <section class="tj-blog-section section-gap slidebar-stickiy-container">
            <div class="container">
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <?php if (!empty($blog_tags)) { ?>
                        <h3>No blogs found with tag: <strong><?php $blog_tags ?></strong></h3>
                    <?php } else { ?>
                        <h3>No blogs found.</h3>';
                    <?php } ?>
                </div>
            </div>
        </section>
    <?php } ?>
</main>

<?php include "footer.php" ?>