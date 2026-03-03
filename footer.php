<!-- start: Footer Section -->
<footer class="tj-footer-section footer-2 h5-footer  h6-footer  h8-footer   section-gap-x">
    <div class="h6-footer-logo-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="h8-footer-logo-wrapper">
                        <?php
                        $footer_logo_query = $cn->selectdb("SELECT image_name FROM `tbl_logo` WHERE logo_id=2");
                        if ($cn->numRows($footer_logo_query) > 0) {
                            $footer_logo = $cn->fetchAssoc($footer_logo_query);
                        ?>
                            <div class="h6-footer-logo h8-footer-logo">
                                <a href="./" class="wow fadeInLeftBig" data-wow-delay=".3s">
                                    <img src="logo/big_img/<?php echo $footer_logo['image_name']; ?>" alt="<?php echo $footer_logo['image_name']; ?>">
                                </a>
                            </div>
                        <?php } ?>
                        <div class="h8-footer-logo-content wow fadeInRightBig" data-wow-delay=".4s">
                            <?php
                            $footer_text_query = $cn->selectdb("SELECT page_desc FROM `tbl_page` WHERE page_id=15");
                            if ($cn->numRows($footer_text_query) > 0) {
                                $footer_text = $cn->fetchAssoc($footer_text_query);
                            ?>
                                <div class="footer-text">
                                    <?php echo $footer_text['page_desc']; ?>
                                </div>
                            <?php } ?>
                            <?php
                            $footer_social_query = $cn->selectdb("SELECT icon_name,link_url FROM `tbl_socialmedia` ORDER BY recordListingID");
                            if ($cn->numRows($footer_social_query) > 0) {
                            ?>
                                <div class="social-links style-3">
                                    <ul>
                                        <?php while ($footer_social = $cn->fetchAssoc($footer_social_query)) { ?>
                                            <li><a href="<?php echo $footer_social['link_url']; ?>" target="_blank"><i
                                                        class="fa-brands <?php echo $footer_social['icon_name']; ?>"></i></a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="footer-main-area h8-footer-main">
        <div class="container">
            <div class="row justify-content-between">
                <?php
                $footer_contact_query = $cn->selectdb("SELECT email,contact_no,contact_desc FROM `tbl_contact` WHERE con_id=1");
                if ($cn->numRows($footer_contact_query) > 0) {
                    $footer_contact = $cn->fetchAssoc($footer_contact_query);
                    $emails = array_filter(explode(",", $footer_contact['email']));
                    $contacts = array_filter(explode(",", $footer_contact['contact_no']));
                ?>
                    <div class="col-xl-3 col-lg-3  col-md-6">
                        <div class="footer-widget widget-contact h6-footer-contact h8-footer-contact wow fadeInUp"
                            data-wow-delay=".3s">
                            <h5 class="title">Our Office</h5>
                            <div class="footer-contact-info">
                                <div class="contact-item">
                                    <span><?php echo $footer_contact['contact_desc']; ?></span>
                                </div>
                                <div class="contact-item">
                                    <?php foreach ($contacts as $contact) { ?>
                                        <a href="tel:<?php echo str_replace(" ", "", $contact); ?>">P: <?php echo $contact; ?></a>
                                    <?php } ?>
                                    <?php foreach ($emails as $email) { ?>
                                        <a href="mailto:<?php echo $email; ?>">M: <?php echo $email; ?></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <?php
                $footer_products_query = $cn->selectdb("SELECT slug,product_name FROM `tbl_product` ORDER BY recordListingID LIMIT 6");
                if ($cn->numRows($footer_products_query) > 0) {
                ?>
                    <div class="col-xl-3  col-lg-3 col-md-6">
                        <div class="footer-widget footer-col-2 widget-nav-menu h6-footer-col-2  h8-footer-col-2 wow fadeInUp"
                            data-wow-delay=".4s">
                            <h5 class="title">Products</h5>
                            <ul>
                                <?php while ($footer_products = $cn->fetchAssoc($footer_products_query)) { ?>
                                    <li><a href="Product_Details/<?php echo $footer_products['slug']; ?>/"><?php echo $footer_products['product_name']; ?></a></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                <?php } ?>
                <div class="col-xl-2 col-lg-2 col-md-6">
                    <div class="footer-widget footer-col-3 widget-nav-menu h6-footer-col-3  h8-footer-col-3 wow fadeInUp"
                        data-wow-delay=".5s">
                        <h5 class="title">Resources</h5>
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li><a href="About_Us/">About Us</a></li>
                            <li><a href="Sustainability/">Sustainability</a></li>
                            <li><a href="Blogs/">Blog</a></li>
                            <li><a href="Careers/">Careers</a></li>
                            <li><a href="Contact_Us/">Contact us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="footer-widget widget-subscribe h6-footer-subscribe h8-footer-subscribe wow fadeInUp"
                        data-wow-delay=".6s">
                        <h3 class="title title-anim">Subscribe to Our Newsletter.</h3>
                        <div class="subscribe-form">
                            <form action="newsletter.php" method="post">
                                <input type="text" name="name" placeholder="Enter name">
                                <input type="email" name="email" placeholder="Enter email">
                                <button type="submit" name="submit"><i class="tji-plane"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tj-copyright-area-2 h5-footer-copyright h8-footer-copyright">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="copyright-content-area">
                        <div class="copyright-text">
                            <p>&copy; <?php echo date("Y"); ?> <a href="./" target="_blank">Vision Plastic</a>
                                All right reserved. Developed By <a href="https://www.icedinfotech.com">ICED Infotech</a></p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-shape-1">
        <img src="assets/images/shape/pattern-2.svg" alt="">
    </div>
    <div class="bg-shape-2">
        <img src="assets/images/shape/pattern-3.svg" alt="">
    </div>
    <div class="bg-shape-3 wow fadeInUpBig" data-wow-delay="1s">
        <img src="assets/images/shape/h8-footer-shape-blur-1.svg" alt="">
    </div>
    <div class="bg-shape-4 wow fadeInDownBig" data-wow-delay=".8s">
        <img src="assets/images/shape/h8-footer-shape-blur-2.svg" alt="">
    </div>
</footer>
<!-- end: Footer Section -->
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