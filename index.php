<?php
$page_id = 1;
include "header.php"
?>

<main id="primary" class="site-main">
  <div class="top-space-15"></div>

  <?php
  $slider_query = $cn->selectdb("SELECT * FROM `tbl_slider` ORDER BY recordListingID");
  if ($cn->numRows($slider_query) > 0) {
  ?>
    <!-- start: Banner Section -->
    <section class="tj-slider-section">
      <div class="swiper hero-slider">
        <div class="swiper-wrapper">
          <?php while ($slider = $cn->fetchAssoc($slider_query)) {
            $fullslidertitle = array_filter(explode(" ", $slider['image_title']));
          ?>
            <div class="swiper-slide tj-slider-item">
              <div class="slider-bg-image" data-bg-image="slider/big_img/<?php echo $slider['image_name']; ?>"></div>
              <div class="container">
                <div class="slider-wrapper">
                  <div class="slider-content">
                    <h1 class="slider-title"><?php echo implode(" ", array_slice($fullslidertitle, 0, -2)); ?> <span><?php echo implode(" ", array_slice($fullslidertitle, -2)); ?></span></h1>
                    <div class="slider-desc"><?php echo $slider['desc_slider']; ?></div>
                    <div class="slider-btn">
                      <a class="tj-primary-btn" href="<?php echo $slider['slug']; ?>">
                        <span class="btn-text"><span><?php echo $slider['meta_tag_title']; ?></span></span>
                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
        <div class="hero-navigation d-inline-flex wow fadeIn" data-wow-delay="1.5s">
          <div class="slider-prev">
            <span class="anim-icon">
              <i class="tji-arrow-left"></i>
              <i class="tji-arrow-left"></i>
            </span>
          </div>
          <div class="slider-next">
            <span class="anim-icon">
              <i class="tji-arrow-right"></i>
              <i class="tji-arrow-right"></i>
            </span>
          </div>
        </div>
      </div>
      <?php
      $slider_thumb_query = $cn->selectdb("SELECT image_name FROM `tbl_slider` ORDER BY recordListingID");
      if ($cn->numRows($slider_thumb_query)) {
      ?>
        <div class="swiper hero-thumb wow fadeIn" data-wow-delay="2s">
          <div class="swiper-wrapper">
            <?php while ($slider_thumb = $cn->fetchAssoc($slider_thumb_query)) { ?>
              <div class="swiper-slide thumb-item">
                <img src="slider/big_img/<?php echo $slider_thumb['image_name']; ?>" alt="Thumbnail">
              </div>
            <?php } ?>
          </div>
        </div>
      <?php } ?>
      <div class="circle-text-wrap wow fadeInUp" data-wow-delay="1s">
        <span class="circle-text" data-bg-image="assets/images/hero/visionplastic.webp"></span>
        <a class="circle-icon" href="About_Us/"><i class="tji-arrow-down-big"></i></a>
      </div>
    </section>
    <!-- end: Banner Slider -->
  <?php } ?>

  <?php
  $marquee_query = $cn->selectdb("SELECT product_name FROM `tbl_product` ORDER BY recordListingID");
  if ($cn->numRows($marquee_query) > 0) {
  ?>
    <!-- start: Maquee Area -->
    <section class="h8-maquee z-2 section-gap-x">
      <div class="h5-maquee-inner h8-maquee-inner">
        <div class="swiper h5-maquee-slider">
          <div class="swiper-wrapper  h5-maquee-slider-wrapper">
            <?php while ($marquee = $cn->fetchAssoc($marquee_query)) { ?>
              <div class="swiper-slide h5-maquee-slider-item">
                <div class="marquee-box">
                  <div class="marquee-icon-wrapper">
                    <div class="marquee-icon">//</div>
                  </div>
                  <div class="marquee-title">
                    <h4 class="title"><?php echo $marquee['product_name']; ?></h4>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </section>
    <!-- end: Maquee Area -->
  <?php } ?>

  <!-- start: About Section -->
  <section class="tj-about-section h8-about section-gap">
    <?php
    $know_us_query = $cn->selectdb("SELECT * FROM `tbl_page` WHERE page_id=9");
    if ($cn->numRows($know_us_query) > 0) {
      $know_us = $cn->fetchAssoc($know_us_query);
    ?>
      <div class="container">
        <div class="row row-gap-4">
          <div class="col-12">
            <div class="about-content-area-2 wow fadeInUp" data-wow-delay=".3s">
              <div class="sec-heading style-3">
                <div class="row">
                  <div class="col-12 col-lg-4">
                    <div class="h8-about-left">
                      <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $know_us['slug']; ?></span>
                    </div>
                  </div>
                  <div class="col-12 col-lg-8">
                    <div class="h8-about-content-inner">
                      <h2 class="sec-title title-highlight"><?php echo $know_us['page_name']; ?></h2>
                    </div>
                  </div>
                </div>
                <div class="row align-items-center">
                  <?php
                  $know_us_video_query = $cn->selectdb("SELECT small_desc,extra_icon FROM `tbl_addmore` WHERE page_id=9 AND title LIKE 'Video link'");
                  if ($cn->numRows($know_us_video_query) > 0) {
                    $know_us_video = $cn->fetchAssoc($know_us_video_query);
                  ?>
                    <div class="col-12 col-lg-4">
                      <div class="h8-about-video">
                        <img src="icon/big_img/<?php echo $know_us_video['extra_icon']; ?>" alt="<?php echo $know_us['image']; ?>">
                        <a class="h8-about-video-btn video-popup" href="<?php echo strip_tags($know_us_video['small_desc']); ?>"
                          data-autoplay="true" data-vbtype="video">
                          <i class="tji-play"></i>
                        </a>
                      </div>
                    </div>
                  <?php } ?>
                  <div class="col-12 col-lg-8">
                    <div class="h8-about-item-wrapper">
                      <?php
                      $know_us_counter_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE page_id=9 AND title REGEXP '^[0-9]+$' LIMIT 1");
                      if ($cn->numRows($know_us_counter_query) > 0) {
                        $know_us_counter = $cn->fetchAssoc($know_us_counter_query);
                      ?>
                        <div class="h8-about-item h8-about-item-counter">
                          <div class="countup-item style-2">
                            <div class="count-inner">
                              <div class="inline-content">
                                <span class="odometer countup-number" data-count="<?php echo $know_us_counter['title']; ?>"></span>
                                <sup class="count-plus"><?php echo strip_tags($know_us_counter['extra_desc']); ?></sup>
                              </div>
                              <span class="count-text"><?php echo strip_tags($know_us_counter['small_desc']); ?></span>
                            </div>
                          </div>
                        </div>
                      <?php } ?>
                      <div class="h8-about-item h8-about-item-desc">
                        <div class="h8-about-item-content">
                          <p class="desc"><?php echo strip_tags($know_us['page_desc']); ?></p>
                          <?php
                          $know_us_button_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE page_id=9 AND title LIKE 'Button'");
                          if ($cn->numRows($know_us_button_query) > 0) {
                            $know_us_button = $cn->fetchAssoc($know_us_button_query);
                          ?>
                            <div class="about-btn-area-2 wow fadeInUp" data-wow-delay="1s">
                              <a class="tj-primary-btn" href="<?php echo strip_tags($know_us_button['extra_desc']); ?>">
                                <span class="btn-text"><span><?php echo strip_tags($know_us_button['small_desc']); ?></span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                              </a>
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
    <?php
    $clients_query = $cn->selectdb("SELECT client_name,image_title FROM `tbl_client` ORDER BY recordListingID");
    if ($cn->numRows($clients_query) > 0) {
    ?>
      <div class="container-fluid client-container-2 gap-top">
        <div class="row">
          <div class="col-12">
            <div class="swiper client-slider client-slider-3">
              <div class="swiper-wrapper">
                <?php while ($clients = $cn->fetchAssoc($clients_query)) { ?>
                  <div class="swiper-slide client-item">
                    <div class="client-logo">
                      <img src="client/big_img/<?php echo $clients['image_title']; ?>" alt="<?php echo $clients['client_name']; ?>">
                    </div>
                  </div>
                <?php } ?>
               
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
    
  </section>
  <!-- end: About Section -->

  <?php
  $why_choose_us_title_query = $cn->selectdb("SELECT image,page_name,slug FROM `tbl_page` WHERE page_id=10");
  if ($cn->numRows($why_choose_us_title_query) > 0) {
    $why_choose_us_title = $cn->fetchAssoc($why_choose_us_title_query);
  ?>
    <!-- start: Choose Section -->
    <section id="choose" class="tj-choose-section h8-choose  section-gap-x">
      <div class="container-fluid gap-0">
        <div class="row align-items-center flex-column-reverse flex-lg-row">
          <div class="col-12 col-lg-6 align-self-stretch">
            <div class="h8-choose-banner">
              <img data-speed=".8" class="wow fadeInLeftBig" data-wow-delay=".3s"
                src="page/big_img/<?php echo $why_choose_us_title['image']; ?>" alt="<?php echo $why_choose_us_title['image']; ?>">
            </div>
          </div>
          <div class="col-12 col-lg-6">
            <div class="h8-choose-content-wrapper">
              <div class="sec-heading style-3">
                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $why_choose_us_title['slug']; ?></span>
                <h2 class="sec-title title-anim"><?php echo $why_choose_us_title['page_name']; ?></h2>
              </div>
              <?php
              $why_choose_us_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE page_id=10 ORDER BY title LIMIT 3");
              if ($cn->numRows($why_choose_us_query) > 0) {
              ?>
                <div class="h8-choose-box-wrapper ">
                  <?php while ($why_choose_us = $cn->fetchAssoc($why_choose_us_query)) { ?>
                    <div class="choose-box h6-choose-box h8-choose-box  wow fadeInUp" data-wow-delay=".3s">
                      <div class="choose-content">
                        <div class="choose-icon">
                          <img src="icon/big_img/<?php echo $why_choose_us['extra_icon']; ?>" alt="<?php echo $why_choose_us['extra_icon']; ?>">
                        </div>
                        <div>
                          <h4 class="title"><?php echo strip_tags($why_choose_us['small_desc']); ?></h4>
                          <p class="desc"><?php echo strip_tags($why_choose_us['extra_desc']); ?></p>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
      <div class="bg-shape-2">
        <img src="assets/images/shape/pattern-3.svg" alt="">
      </div>
    </section>
    <!-- end: Choose Section -->
  <?php } ?>

  <?php
  $product_query = $cn->selectdb("SELECT slug,product_image,product_name FROM `tbl_product` ORDER BY recordListingID");
  if ($cn->numRows($product_query) > 0) {
  ?>
    <!-- start: Project Section -->
    <section class="h8-project section-gap section-gap-x">
      <?php
      $product_title_query = $cn->selectdb("SELECT slug,page_name FROM `tbl_page` WHERE page_id=11");
      if ($cn->numRows($product_title_query) > 0) {
        $product_title = $cn->fetchAssoc($product_title_query);
      ?>
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="sec-heading-wrap">
                <div class="sec-heading style-3 m-0">
                  <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $product_title['slug']; ?></span>
                </div>
                <div class="heading-wrap-content">
                  <div class="sec-heading style-3">
                    <h2 class="sec-title title-anim"><?php echo $product_title['page_name']; ?></h2>
                  </div>
                  <div class="slider-navigation d-none d-md-inline-flex wow fadeInUp" data-wow-delay=".5s">
                    <div class="slider-prev">
                      <span class="anim-icon">
                        <i class="tji-arrow-left"></i>
                        <i class="tji-arrow-left"></i>
                      </span>
                    </div>
                    <div class="slider-next">
                      <span class="anim-icon">
                        <i class="tji-arrow-right"></i>
                        <i class="tji-arrow-right"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
      <div class="container container-end-align  wow bounceInRight" data-wow-delay=".3s">
        <div class="row">
          <div class="col-12">
            <div class="project-wrapper h7-project-wrapper h8-project-wrapper">
              <div class="h8-project-slider swiper">
                <div class="swiper-wrapper">
                  <?php while ($product = $cn->fetchAssoc($product_query)) { ?>
                    <div class="swiper-slide">
                      <div class="project-item h4-project-item">
                        <div class="project-img">
                          <img src="product/big_img/<?php echo $product['product_image']; ?>" alt="<?php echo $product['product_image']; ?>">
                        </div>
                        <div class="project-content">
                          <div class="project-text">
                            <div>
                              <h3 class="title"><a href="Product_Details/<?php echo $product['slug']; ?>/"><?php echo $product['product_name']; ?></a></h3>
                            </div>
                            <a class="tji-icon-btn" href="Product_Details/<?php echo $product['slug']; ?>/">
                              <i class="tji-arrow-right-long"></i>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
                <div class="swiper-pagination-area"></div>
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
    <!-- end: Project Section -->
  <?php } ?>

  <?php
  $capabilities_title_query = $cn->selectdb("SELECT slug,page_name,image FROM `tbl_page` WHERE page_id=12");
  if ($cn->numRows($capabilities_title_query) > 0) {
    $capabilities_title = $cn->fetchAssoc($capabilities_title_query);
  ?>
    <!-- start: Fun fact Section -->
    <section class=" h8-funfact section-gap section-gap-x">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="sec-heading style-3 sec-heading-centered">
              <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $capabilities_title['slug']; ?></span>
              <h2 class="sec-title title-anim"><?php echo $capabilities_title['page_name']; ?></h2>
            </div>
          </div>
        </div>
        <div class="row justify-content-between">
          <div class="col-12 col-lg-6">
            <div class="h8-funfact-banner wow fadeInLeft" data-wow-delay=".3s">
              <div class="h8-funfact-banner-img">
                <img src="page/big_img/<?php echo $capabilities_title["image"]; ?>" alt="<?php echo $capabilities_title["image"]; ?>">
              </div>
              <?php
              $capabilities_contact_query = $cn->selectdb("SELECT contact_no FROM `tbl_contact` WHERE con_id=1");
              if ($cn->numRows($capabilities_contact_query) > 0) {
                $capabilities_contact = $cn->fetchAssoc($capabilities_contact_query);
                $numbers = array_filter(explode(",", $capabilities_contact['contact_no']));
              ?>
                <div class="box-area">
                  <div class="call-box wow fadeInUp" data-wow-delay=".5s">
                    <h4 class="title">Get Started Free Call? </h4>
                    <span class="call-icon"><i class="tji-phone"></i></span>
                    <?php foreach ($numbers as $number) { ?>
                      <a class="number" href="tel:<?php echo str_replace(" ", "", $number); ?>"><span><?php echo $number; ?></span></a>
                    <?php } ?>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
          <?php
          $capabilities_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE page_id=12");
          if ($cn->numRows($capabilities_query) > 0) {
          ?>
            <div class="col-12 col-lg-6 pl-0">
              <div class="h8-funfact-wrapper">
                <?php while ($capabilities = $cn->fetchAssoc($capabilities_query)) {
                  $number_with_symbol = array_filter(explode(",", strip_tags($capabilities['small_desc'])));
                ?>
                  <div class="countup-item style-2 h8-funfact-item">
                    <div class="count-inner">
                      <div class="inline-content">
                        <span class="odometer countup-number" data-count="<?php echo (int)$number_with_symbol[0]; ?>
                        "></span>
                        <span class="count-plus"><?php echo $number_with_symbol[1]; ?></span>
                      </div>
                      <div class="counter-desc">
                        <h4 class="counter-title"><?php echo $capabilities['title']; ?></h4>
                        <p class="count-text"><?php echo strip_tags($capabilities['extra_desc']); ?></p>
                      </div>
                    </div>
                  </div>
                <?php } ?>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>
    <!-- end: Fun fact Section -->
  <?php } ?>

  <?php
  $testimonial_query = $cn->selectdb("SELECT * FROM `tbl_testimonial` ORDER BY recordListingID");
  if ($cn->numRows($testimonial_query) > 0) {
  ?>
    <!-- start: Testimonial Section -->
    <section class="h8-testimonial section-gap">
      <?php
      $testimonial_title_query = $cn->selectdb("SELECT slug,page_name FROM `tbl_page` WHERE page_id=13");
      if ($cn->numRows($testimonial_title_query) > 0) {
        $testimonial_title = $cn->fetchAssoc($testimonial_title_query);
      ?>
        <div class="container">
          <div class="row justify-content-between">
            <div class="col-12">
              <div class="sec-heading style-3 sec-heading-centered ">
                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $testimonial_title['slug']; ?></span>
                <h2 class="sec-title title-anim"><?php echo $testimonial_title['page_name']; ?></h2>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
      <div class="container-fluid gap-0">
        <div class="row">
          <div class="col-12">
            <div class="testimonial-wrapper h8-testimonial-wrapper wow fadeInUpBig" data-wow-delay=".3s">
              <div class="swiper swiper-container h8-testimonial-slider">
                <div class="swiper-wrapper">
                  <?php while ($testimonial = $cn->fetchAssoc($testimonial_query)) {
                    $stars = min(5, $testimonial['meta_tag_keywords']);
                    $width = $stars * 20;
                  ?>
                    <div class="swiper-slide">
                      <div class="testimonial-item">
                        <div class="star-ratings">
                          <div class="fill-ratings" style="width: <?= $width ?>%">
                            <span>★★★★★</span>
                          </div>
                          <div class="empty-ratings">
                            <span>★★★★★</span>
                          </div>
                        </div>
                        <div class="desc">
                          <?php echo $testimonial['description']; ?>
                        </div>
                        <div class="testimonial-author">
                          <div class="author-inner">
                            <div class="author-img">
                              <img src="testimonial/big_img/<?php echo $testimonial['image_name']; ?>" alt="<?php echo $testimonial['image_name']; ?>">
                            </div>
                            <div class="author-header">
                              <h5 class="title"><?php echo $testimonial['image_title']; ?></h5>
                              <span class="designation"><?php echo $testimonial['meta_tag_title']; ?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
                <div class="swiper-pagination-area"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end: Testimonial Section -->
  <?php } ?>

  <?php
  $blog_query = $cn->selectdb("SELECT b.slug,b.blog_name,b.blog_image,b.price,b.bdate,b.cat_id,c.cat_id,c.cat_name FROM `tbl_blog` AS b JOIN `tbl_blogcategory` AS c ON b.cat_id=c.cat_id ORDER BY b.recordListingID LIMIT 3");
  if ($cn->numRows($blog_query) > 0) {
  ?>
    <!-- start: Blog Section -->
    <section class="tj-blog-section-2 h8-blog section-gap slidebar-stickiy-container">
      <div class="container">
        <div class="row">
          <?php
          $blog_title_query = $cn->selectdb("SELECT slug,page_name,meta_tag_title,meta_tag_description FROM `tbl_page` WHERE page_id=14");
          if ($cn->numRows($blog_title_query) > 0) {
            $blog_title = $cn->fetchAssoc($blog_title_query);
          ?>
            <div class="col-12 col-lg-4 col-xl-3">
              <div class="sec-heading style-3 slidebar-stickiy">
                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $blog_title['meta_tag_description']; ?></span>
                <h2 class="sec-title title-anim"><?php echo $blog_title['page_name']; ?></h2>
                <div class="h8-blog-more wow fadeInUp" data-wow-delay=".8s">
                  <a class="tj-primary-btn" href="<?php echo $blog_title['slug']; ?>">
                    <span class="btn-text"><span><?php echo $blog_title['meta_tag_title']; ?></span></span>
                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                  </a>
                </div>
              </div>
            </div>
          <?php } ?>
          <div class="col-12 col-lg-8 col-xl-9">
            <div class="blog-wrapper h8-blog-wrapper">
              <?php while ($blog = $cn->fetchAssoc($blog_query)) {
                $month = date("M", strtotime($blog['bdate']));
                $date = date("d", strtotime($blog['bdate']));
              ?>
                <div class="blog-item style-2 wow fadeInUp" data-wow-delay=".3s">
                  <div class="blog-thumb">
                    <a href="Blog_Details/<?php echo $blog['slug']; ?>/"><img src="blog/big_img/<?php echo $blog['blog_image']; ?>" alt="<?php echo $blog['blog_image']; ?>"></a>
                    <div class="blog-date">
                      <span class="date"><?php echo $date; ?></span>
                      <span class="month"><?php echo $month; ?></span>
                    </div>
                  </div>
                  <div class="blog-content">
                    <div class="title-area">
                      <div class="blog-meta">
                        <span class="categories"><a href="Blogs/"><?php echo $blog['cat_name']; ?></a></span>
                        <span>By <a href="Blogs/"><?php echo $blog['price']; ?></a></span>
                      </div>
                      <h3 class="title"><a href="Blog_Details/<?php echo $blog['slug']; ?>/"><?php echo $blog['blog_name']; ?></a></h3>
                    </div>
                    <a class="text-btn" href="Blog_Details/<?php echo $blog['slug']; ?>/">
                      <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                      <span class="btn-text"><span>Read More</span></span>
                    </a>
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
  @media screen and (max-width:500px) {
    .header-wrapper {
      /* justify-content: space-between; */
      flex-wrap: nowrap;
    }

    .h8-hero-content .h8-hero-title span:nth-child(2) {
      width: 63%;
    }

    @media only screen and (min-width: 576px) and (max-width: 767px),
    (max-width: 575px) {
      .h8-hero-box {
        margin-top: 20px;
      }
    }

    .h8-about-item-desc .desc {
      max-width: 100%;
      width: 65%;
    }
  }
</style>