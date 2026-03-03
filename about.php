<?php
$page_id = 2;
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
  $choose_title_query = $cn->selectdb("SELECT page_name,slug,meta_tag_title,meta_tag_description FROM `tbl_page` WHERE page_id=16");
  if ($cn->numRows($choose_title_query) > 0) {
    $choose_title = $cn->fetchAssoc($choose_title_query);
    $page_choose_title = array_filter(explode(" ", $choose_title['page_name']));
    $first_title = implode(" ", array_slice($page_choose_title, 0, -1));
    $last_title = implode(" ", array_slice($page_choose_title, -1));
  ?>
    <!-- start: Choose Section -->
    <section id="values" class="tj-choose-section section-gap">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="sec-heading-wrap">
              <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $choose_title['meta_tag_title']; ?></span>
              <div class="heading-wrap-content">
                <div class="sec-heading">
                  <h2 class="sec-title title-anim"><?php echo $first_title; ?> <span><?php echo $last_title; ?></span></h2>
                </div>
                <div class="btn-wrap wow fadeInUp" data-wow-delay=".6s">
                  <a class="tj-primary-btn" href="<?php echo $choose_title['slug']; ?>">
                    <span class="btn-text"><span><?php echo $choose_title['meta_tag_description']; ?></span></span>
                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php
        $choose_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE page_id=16");
        if ($cn->numRows($choose_query) > 0) {
        ?>
          <div class="row row-gap-4 rightSwipeWrap">
            <?php while ($choose = $cn->fetchAssoc($choose_query)) { ?>
              <div class="col-lg-4">
                <div class="choose-box right-swipe">
                  <div class="choose-content">
                    <div class="choose-icon">
                      <img src="icon/big_img/<?php echo $choose['extra_icon']; ?>" alt="<?php echo $choose['extra_icon']; ?>">
                    </div>
                    <h4 class="title"><?php echo strip_tags($choose['small_desc']); ?></h4>
                    <p class="desc"><?php echo strip_tags($choose['extra_desc']); ?></p>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    </section>
    <!-- end: Choose Section -->
  <?php } ?>

  <?php
  $history_title_query = $cn->selectdb("SELECT page_name,slug FROM `tbl_page` WHERE page_id=23");
  if ($cn->numRows($history_title_query) > 0) {
    $history_title = $cn->fetchAssoc($history_title_query);
    $fullhistory = array_filter(explode(" ", $history_title['page_name']));
    $firsthistory = implode(" ", array_slice($fullhistory, 0, -1));
    $lasthistory = implode(" ", array_slice($fullhistory, -1));
  ?>
    <!-- start: History title Section -->
    <section id="history" class="tj-history section-gap">
      <div class="container">
        <div class="row rg-30 justify-content-between">
          <div class="col-xl-10">
            <div class="sec-heading mb-0">
              <span class="sub-title wow fadeInUp" data-wow-delay="0.1s"><i class="tji-box"></i> <?php echo $history_title['slug']; ?></span>
              <h2 class="sec-title text-anim"><?php echo $firsthistory; ?> <span><?php echo $lasthistory; ?></span></h2>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end: History tile Section -->
  <?php } ?>

  <?php
  $history_query = $cn->selectdb("SELECT slug,page_name,page_desc,multi_images FROM `tbl_page` WHERE page_parent_id=23 ORDER BY slug");
  if ($cn->numRows($history_query) > 0) {
    $history_count = 01;
  ?>
    <!-- start: History Section -->
    <section class="tj-history-area section-bottom-gap">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="timeline">
              <?php while ($history = $cn->fetchAssoc($history_query)) {
                $multi_imgs = array_filter(explode(",", $history['multi_images']));
              ?>
                <div class="timeline-inner wow fadeInUp" data-wow-delay="0.1s">
                  <div class="date"><?php echo $history['slug']; ?></div>
                  <div class="content">
                    <div class="top">
                      <span>0<?php echo $history_count; ?>.</span>
                      <h4 class="title"><?php echo $history['page_name']; ?></h4>
                      <?php echo $history['page_desc']; ?>
                    </div>
                  </div>
                </div>
              <?php
                $history_count++;
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end: History Section -->
  <?php } ?>

  <?php
  $about_title_query = $cn->selectdb("SELECT slug,page_name,image FROM `tbl_page` WHERE page_id=17");
  if ($cn->numRows($about_title_query) > 0) {
    $about_title = $cn->fetchAssoc($about_title_query);
    $full_about = array_filter(explode(" ", $about_title['page_name']));
    $firstabout = implode(" ", array_slice($full_about, 0, -1));
    $lastabout = implode(" ", array_slice($full_about, -1));
  ?>
    <!-- start: About Section -->
    <section id="mission-and-vision" class="tj-about-section-2 section-gap section-gap-x">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-lg-6 order-lg-1 order-2">
            <div class="about-img-area style-2 wow fadeInLeft" data-wow-delay=".3s">
              <div class="about-img overflow-hidden">
                <img data-speed=".8" src="page/big_img/<?php echo $about_title['image']; ?>" alt="<?php echo $about_title['image']; ?>">
              </div>
              <?php
              $about_progress_query = $cn->selectdb("SELECT small_desc,extra_desc FROM `tbl_addmore` WHERE title='Progress' AND page_id=17");
              if ($cn->numRows($about_progress_query) > 0) {
              ?>
                <div class="box-area style-2">
                  <div class="progress-box wow fadeInUp" data-wow-delay=".3s">
                    <?php
                    $about_progress_title_query = $cn->selectdb("SELECT small_desc FROM `tbl_addmore` WHERE title='Progress Title' AND page_id=17");
                    if ($cn->numRows($about_progress_title_query) > 0) {
                      $about_progress_title = $cn->fetchAssoc($about_progress_title_query);
                    ?>
                      <h4 class="title"><?php echo strip_tags($about_progress_title['small_desc']); ?></h4>
                    <?php } ?>
                    <ul class="tj-progress-list">
                      <?php while ($about_progress = $cn->fetchAssoc($about_progress_query)) { ?>
                        <li>
                          <h6 class="tj-progress-title"><?php echo strip_tags($about_progress['small_desc']); ?></h6>
                          <div class="tj-progress">
                            <span class="tj-progress-percent"><?php echo strip_tags($about_progress['extra_desc']); ?>%</span>
                            <div class="tj-progress-bar" data-percent="<?php echo intval(strip_tags($about_progress['extra_desc'])); ?>">
                            </div>
                          </div>
                        </li>
                      <?php } ?>
                    </ul>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 order-lg-2 order-1">
            <div class="about-content-area">
              <div class="sec-heading">
                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $about_title['slug']; ?></span>
                <h2 class="sec-title title-anim"><?php echo $firstabout; ?> <span><?php echo $lastabout; ?></span>
                </h2>
              </div>
            </div>
            <?php
            $about_misvis_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE title LIKE '%Mission%' OR title LIKE '%Vision%' AND page_id=17");
            if ($cn->numRows($about_misvis_query) > 0) {
              $vismis_count = 1;
            ?>
              <div class="about-bottom-area">
                <?php while ($about_misvis = $cn->fetchAssoc($about_misvis_query)) { ?>
                  <div class="mission-vision-box wow <?php echo $vismis_count % 2 != 0 ? 'fadeInLeft' : 'fadeInRight'; ?>" data-wow-delay=".5s">
                    <h4 class="title"><?php echo $about_misvis['title']; ?></h4>
                    <p class="desc"><?php echo strip_tags($about_misvis['small_desc']); ?></p>
                    <?php echo $about_misvis['extra_desc']; ?>
                  </div>
                <?php
                  $vismis_count++;
                }
                ?>
              </div>
            <?php } ?>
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
    <!-- end: About Section -->
  <?php } ?>

  <?php
  $client_query = $cn->selectdb("SELECT client_name,image_title FROM `tbl_client` ORDER BY recordListingID");
  if ($cn->numRows($client_query) > 0) {
  ?>
    <!-- start: Client Section -->
    <section class="tj-client-section client-section-gap-2 wow fadeInUp" data-wow-delay=".4s">
      <div class="container-fluid client-container">
        <div class="row">
          <div class="col-12">
            <?php
            $client_title_query = $cn->selectdb("SELECT page_name FROM `tbl_page` WHERE page_id=18");
            if ($cn->numRows($client_title_query) > 0) {
              $client_title = $cn->fetchAssoc($client_title_query);
              $fullclient = array_filter(explode(" ", $client_title['page_name']));
              $firstclient = implode(" ", array_slice($fullclient, 0, -6));
              $numbers = implode(" ", array_slice($fullclient, -6, -4));
              $thirdclient = implode(" ", array_slice($fullclient, -4, -3));
              $company_name = implode(" ", array_slice($fullclient, -3, -1));
              $fifthclient = implode(" ", array_slice($fullclient, -1));
            ?>
              <div class="client-content">
                <h5 class="sec-title"><?php echo $firstclient; ?> <span class="client-numbers"><?php echo $numbers; ?></span> <?php echo $thirdclient; ?>
                  <span class="client-text"><?php echo $company_name; ?></span> <?php echo $fifthclient; ?>
                </h5>
              </div>
            <?php } ?>
            <div class="swiper client-slider client-slider-1">
              <div class="swiper-wrapper">
                <?php while ($client = $cn->fetchAssoc($client_query)) { ?>
                  <div class="swiper-slide client-item">
                    <div class="client-logo">
                      <img src="client/big_img/<?php echo $client['image_title']; ?>" alt="<?php echo $client['client_name']; ?>">
                    </div>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end: Client Section -->
  <?php } ?>

  <?php
  $testimonial_query = $cn->selectdb("SELECT image_name,image_title,description,meta_tag_title FROM `tbl_testimonial` ORDER BY recordListingID");
  if ($cn->numRows($testimonial_query) > 0) {
  ?>
    <!-- start: Testimonial Section -->
    <section class="tj-testimonial-section-2 section-bottom-gap">
      <div class="container">
        <div class="row row-gap-3">
          <?php
          $testimonial_title_query = $cn->selectdb("SELECT page_name,image FROM `tbl_page` WHERE page_id=19");
          if ($cn->numRows($testimonial_title_query) > 0) {
            $testimonial_title = $cn->fetchAssoc($testimonial_title_query);
            $fulltestimonial = array_filter(explode(" ", $testimonial_title['page_name']));
            $firsttestimonial = implode(" ", array_slice($fulltestimonial, 0, -1));
            $lasttestimonial = implode(" ", array_slice($fulltestimonial, -1));
          ?>
            <div class="col-lg-6 order-lg-2">
              <div class="testimonial-img-area wow fadeInUp" data-wow-delay=".3s">
                <div class="testimonial-img">
                  <img src="page/big_img/<?php echo $testimonial_title['image']; ?>" alt="<?php echo $testimonial_title['image']; ?>">
                  <div class="sec-heading style-2">
                    <h2 class="sec-title title-anim"><?php echo $firsttestimonial; ?> <span><?php echo $lasttestimonial; ?></span></h2>
                  </div>
                </div>
                <?php
                $testimonial_rating_query = $cn->selectdb("SELECT * FROM `tbl_addmore` WHERE title Like '%Ratings%' AND page_id=19");
                if ($cn->numRows($testimonial_rating_query) > 0) {
                  $testimonial_rating = $cn->fetchAssoc($testimonial_rating_query);
                  $width = min(5, (float)strip_tags($testimonial_rating['small_desc']) * 20);
                ?>
                  <div class="box-area">
                    <div class="rating-box wow fadeInUp" data-wow-delay=".5s">
                      <h2 class="title"><?php echo strip_tags($testimonial_rating['small_desc']); ?></h2>
                      <div class="rating-area">
                        <div class="star-ratings">
                          <div class="fill-ratings" style="width: <?php echo $width; ?>%">
                            <span>★★★★★</span>
                          </div>
                          <div class="empty-ratings">
                            <span>★★★★★</span>
                          </div>
                        </div>
                      </div>
                      <span class="rating-text"><?php echo strip_tags($testimonial_rating['extra_desc']); ?></span>
                    </div>
                  </div>
                <?php } ?>
              </div>
            </div>
          <?php } ?>
          <div class="col-lg-6 order-lg-1">
            <div class="testimonial-wrapper wow fadeInUp" data-wow-delay=".5s">
              <div class="swiper testimonial-slider-2">
                <div class="swiper-wrapper">
                  <?php while ($testimonial = $cn->fetchAssoc($testimonial_query)) { ?>
                    <div class="swiper-slide">
                      <div class="testimonial-item">
                        <span class="quote-icon"><i class="tji-quote"></i></span>
                        <div class="desc">
                          <?php echo $testimonial['description']; ?>
                        </div>
                        <div class="testimonial-author">
                          <div class="author-inner">
                            <div class="author-img">
                              <img src="testimonial/big_img/<?php echo $testimonial['image_name']; ?>" alt="<?php echo $testimonial['image_name']; ?>">
                            </div>
                            <div class="author-header">
                              <h4 class="title"><?php echo $testimonial['image_title']; ?></h4>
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
  $team_query = $cn->selectdb("SELECT * FROM `tbl_team` WHERE company_post LIKE '%Leader%' ORDER BY recordListingID");
  if ($cn->numRows($team_query) > 0) {
  ?>
    <!-- start: Team Section -->
    <section id="leadership" class="tj-team-section-3 section-gap section-gap-x">
      <div class="container">
        <?php
        $team_title_query = $cn->selectdb("SELECT page_name,slug FROM `tbl_page` WHERE page_id=20");
        if ($cn->numRows($team_title_query) > 0) {
          $team_title = $cn->fetchAssoc($team_title_query);
          $fullteam = array_filter(explode(" ", $team_title['page_name']));
          $firstteam = implode(" ", array_slice($fullteam, 0, -4));
          $secondteam = implode(" ", array_slice($fullteam, -4, -3));
          $thirdteam = implode(" ", array_slice($fullteam, -3));
        ?>
          <div class="row">
            <div class="col-12">
              <div class="sec-heading text-center">
                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i> <?php echo $team_title['slug']; ?></span>
                <h2 class="sec-title title-anim"><?php echo $firstteam; ?> <span><?php echo $secondteam; ?></span> <?php echo $thirdteam; ?></h2>
              </div>
            </div>
          </div>
        <?php } ?>
        <div class="row leftSwipeWrap">
          <?php while ($team = $cn->fetchAssoc($team_query)) { ?>
            <div class="col-lg-6 col-sm-6">
              <div class="team-item left-swipe">
                <div class="team-img">
                  <div class="team-img-inner">
                    <img src="team/big_img/<?php echo $team['image_name']; ?>" alt="<?php echo $team['image_name']; ?>">
                  </div>
                </div>
                <div class="team-content">
                  <h4 class="title"><?php echo $team['team_title']; ?></h4>
                  <span class="designation"><?php echo $team['company_post']; ?></span>
                  <?php echo $team['description']; ?>
                </div>
              </div>
            </div>
          <?php } ?>
          <div class="bg-shape-1">
            <img src="assets/images/shape/pattern-2.svg" alt="pattern-2.svg">
          </div>
          <div class="bg-shape-2">
            <img src="assets/images/shape/pattern-3.svg" alt="pattern-3.svg">
          </div>
    </section>
    <!-- end: Team Section -->
  <?php } ?>

  <?php
  $faq_query = $cn->selectdb("SELECT faq_title,description FROM `tbl_faq` ORDER BY recordListingID LIMIT 5");
  if ($cn->numRows($faq_query) > 0) {
    $faq_count = 0;
  ?>
    <!-- start: Faq Section -->
    <section class="tj-faq-section section-gap">
      <div class="container">
        <div class="row justify-content-between">
          <?php
          $faq_title_query = $cn->selectdb("SELECT * FROM `tbl_page` WHERE page_id=21");
          if ($cn->numRows($faq_title_query) > 0) {
            $faq_title = $cn->fetchAssoc($faq_title_query);
            $fullfaq = array_filter(explode(" ", $faq_title['page_name']));
            $firstfaq = implode(" ", array_slice($fullfaq, 0, -3));
            $secondfaq = implode(" ", array_slice($fullfaq, -3, -2));
            $thirdfaq = implode(" ", array_slice($fullfaq, -2));
          ?>
            <div class="col-lg-4">
              <div class="content-wrap">
                <div class="sec-heading">
                  <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo $faq_title['meta_tag_title']; ?></span>
                  <h2 class="sec-title title-anim"><?php echo $firstfaq; ?> <span><?php echo $secondfaq; ?></span> <?php echo $thirdfaq; ?></h2>
                </div>
                <p class="desc wow fadeInUp" data-wow-delay=".6s"><?php echo strip_tags($faq_title['page_desc']); ?></p>
                <div class="wow fadeInUp" data-wow-delay=".8s">
                  <a class="tj-primary-btn" href="<?php echo $faq_title['slug']; ?>">
                    <span class="btn-text"><span><?php echo $faq_title['meta_tag_description']; ?></span></span>
                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                  </a>
                </div>
              </div>
            </div>
          <?php } ?>
          <div class="col-lg-8">
            <div class="accordion tj-faq" id="faqOne">
              <?php while ($faq = $cn->fetchAssoc($faq_query)) { ?>
                <div class="accordion-item <?php echo $faq_count == 0 ? 'active' : ''; ?> wow fadeInUp" data-wow-delay=".3s">
                  <button class=" faq-title" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo $faq_count; ?>"
                    aria-expanded="true"><?php echo $faq['faq_title']; ?></button>
                  <div id="faq-<?php echo $faq_count; ?>" class="collapse <?php echo $faq_count == 0 ? 'show' : ''; ?>" data-bs-parent="#faqOne">
                    <div class="accordion-body faq-text">
                      <?php echo $faq['description']; ?>
                    </div>
                  </div>
                </div>
              <?php
                $faq_count++;
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end: Faq Section -->
  <?php } ?>

</main>

<?php include "footer.php" ?>
<style>
  .choose-box .choose-icon img {
    filter: brightness(0) saturate(100%) invert(23%) sepia(74%) saturate(700%) hue-rotate(206deg) brightness(97%) contrast(97%);
  }

  .choose-box:hover .choose-icon img {
    filter: none;
  }
</style>
<script>
  $(document).ready(function() {
    $(".tj-about-section-2 .about-bottom-area .mission-vision-box ul").addClass('list-items');
    $(".tj-about-section-2 .about-bottom-area .mission-vision-box ul li").prepend('<i class="tji-list"></i>');
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {

    function scrollToSection(hash) {
      const offset = 120; // Adjust for your sticky header height

      function attemptScroll() {
        const target = document.querySelector(hash);

        if (target) {
          const top = target.getBoundingClientRect().top + window.pageYOffset - offset;

          window.scrollTo({
            top: top,
            behavior: "smooth"
          });

          return true;
        }
        return false;
      }

      // Try immediately
      if (attemptScroll()) return;

      // Keep checking every 200ms until section loads
      const interval = setInterval(() => {
        if (attemptScroll()) clearInterval(interval);
      }, 200);

      // Stop after 5s for safety
      setTimeout(() => clearInterval(interval), 5000);
    }

    // CASE 1: Coming from another page e.g. About_Us#history
    if (window.location.hash) {
      const hash = window.location.hash;
      setTimeout(() => scrollToSection(hash), 600); // give WOW/GSAP time
    }

    // CASE 2: Clicking menu items INSIDE About page
    document.querySelectorAll('a[href*="#"]').forEach(link => {
      link.addEventListener("click", function(e) {
        const hash = this.hash;
        if (!hash) return;

        e.preventDefault();

        scrollToSection(hash);
      });
    });

  });
</script>