<?php
$page_id = 3;
include "header.php";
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
                            <h1 class="tj-page-title"><?php echo $breadcrumb['page_name']; ?></h1>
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
    $total_query = $cn->selectdb("SELECT COUNT(*) as total FROM `tbl_product`");
    $total_row = $cn->fetchAssoc($total_query);
    $total_records = $total_row['total'];
    $records_per_page = 9;
    $total_pages = ceil($total_records / $records_per_page);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $records_per_page;

    $products_query = $cn->selectdb("SELECT product_name,slug,product_image FROM `tbl_product` ORDER BY recordListingID LIMIT $offset,$records_per_page");
    if ($cn->numRows($products_query) > 0) {
    ?>
        <!-- start: Project Section -->
        <section class="tj-project-section section-gap">
            <div class="container">
                <div class="row row-gap-4">
                    <?php while ($products = $cn->fetchAssoc($products_query)) { ?>
                        <div class="col-xl-4 col-md-6">
                            <div class="project-item wow fadeInUp" data-wow-delay=".1s">
                                <div class="project-img">
                                    <img src="product/big_img/<?php echo $products['product_image']; ?>" alt="<?php echo $products['product_image']; ?>">
                                </div>
                                <div class="project-content">
                                    <div class="project-text">
                                        <h4 class="title"><a href="Product_Details/<?php echo $products['slug']; ?>/"><?php echo $products['product_name']; ?></a></h4>
                                        <a class="project-btn" href="Product_Details/<?php echo $products['slug']; ?>/">
                                            <i class="tji-arrow-right-big"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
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
        </section>
        <!-- end: Project Section -->
    <?php } ?>

</main>

<?php include "footer.php" ?>