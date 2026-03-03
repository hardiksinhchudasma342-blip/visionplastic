<?php
$page_id = 6;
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
    $total_query = $cn->selectdb("SELECT COUNT(*) as total FROM `tbl_career`");
    $total_row = $cn->fetchAssoc($total_query);
    $total_records = $total_row['total'];
    $records_per_page = 6;
    $total_pages = ceil($total_records / $records_per_page);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $records_per_page;
    $career_query = $cn->selectdb("SELECT career_title,meta_tag_title,slug FROM `tbl_career` ORDER BY recordListingID LIMIT $offset,$records_per_page");
    if ($cn->numRows($career_query) > 0) {
    ?>
        <!-- start: Careers Section -->
        <section class="tj-careers-section section-gap">
            <div class="container">
                <div class="row rg-30">
                    <?php while ($career = $cn->fetchAssoc($career_query)) { ?>
                        <div class="col-xl-4 col-md-6">
                            <div class="tj-careers wow fadeInUp" data-wow-delay="0.1s">
                                <div class="tj-careers-icon mb-30">
                                    <i class="<?php echo $career['slug']; ?>"></i>
                                </div>
                                <h4 class="tj-careers-title">
                                    <a href="javascript:void(0)"><?php echo $career['career_title']; ?></a>
                                </h4>
                                <div class="tj-careers-salary">
                                    Position : <span> <?php echo $career['meta_tag_title']; ?> </span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <!-- post pagination -->
                <?php
                if ($total_records > $records_per_page) {
                ?>
                    <div class="tj-pagination d-flex justify-content-center">
                        <ul>
                            <?php if ($page > 1) { ?>
                                <li>
                                    <a class="prev page-numbers" href="Careers/?page=<?php echo $page - 1; ?>"><i class="tji-arrow-left-long"></i></a>
                                </li>
                            <?php } ?>

                            <?php
                            for ($i = 1; $i <= $total_pages; $i++) {
                                if ($i == $page) {
                                    echo '<li><span aria-current="page" class="page-numbers current">' . $i . '</span></li>';
                                } else {
                                    echo '<li><a class="page-numbers" href="Careers/?page=' . $i . '">' . $i . '</a></li>';
                                }
                            }
                            ?>

                            <?php if ($page < $total_pages) { ?>
                                <li>
                                    <a class="next page-numbers" href="Careers/?page=<?php echo $page + 1; ?>"><i class="tji-arrow-right-long"></i></a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>
            </div>
        </section>
        <!-- end: Careers Section -->

        <section class="tj-careers-section section-gap">
            <div class="container tj-careers-form-section">
                <h4 class="widget-title">Apply Online</h4>
                <div class="tj-careers-form">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
                        <div class="form-input">
                            <input type="text" name="cr_name" placeholder="Full name*">
                        </div>
                        <div class="form-input">
                            <input type="email" name="cr_email" placeholder="Enter email*">
                        </div>
                        <div class="form-input">
                            <input type="text" name="cr_phone" placeholder="Phone number*">
                        </div>
                        <div class="form-input">
                            <input type="text" name="cr_experience" placeholder="Experience*">
                        </div>
                        <div class="form-input">
                            <input type="text" name="cr_position" placeholder="Position*">
                        </div>
                        <div class="form-input">
                            <textarea name="cr_cover_letter" placeholder="Cover letter*"></textarea>
                        </div>
                        <div class="form-input reduce">
                            <label class="label" for="inputFile">Attach Resume*</label>
                            <input type="file" id="inputFile" name="resume">
                        </div>
                        <div class="tj-careers-button">
                            <button type="submit" name="career-submit" class="tj-primary-btn">
                                <span class="btn-text"><span>Submit Now</span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    <?php } ?>

</main>

<?php include "footer.php" ?>
<style>
    .tj-careers {
        height: 300px;
    }

    .tj-careers-form-section {
        border-color: var(--tj-color-border-3);
        background-color: var(--tj-color-theme-bg);
        margin-bottom: 30px;
        padding: 30px;
        position: relative;
        z-index: 3;
        border-radius: 10px;
        overflow: hidden;
    }

    .tj-careers-form-section .widget-title {
        color: var(--tj-color-heading-primary);
        font-weight: var(--tj-fw-sbold);
        position: relative;
        margin-bottom: 25px;
        line-height: 1;
        z-index: 1;
    }

    /* ===== Overlay ===== */
    #overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        opacity: 0;
        visibility: hidden;
        transition: opacity .3s ease;
        z-index: 9998;
    }

    /* ===== Modal Wrapper ===== */
    .modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -60%);
        opacity: 0;
        visibility: hidden;
        z-index: 9999;
        transition: opacity .35s ease, transform .35s ease;
        width: 100%;
    }

    /* ===== Modal Box ===== */
    .modal-content {
        background: #fff;
        width: 100%;
        border-radius: 12px;
        position: relative;
        overflow: hidden;
        padding: 25px 0;
        display: flex;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        gap: 25px;
    }

    .modal-content p {
        margin-bottom: 0;
    }

    .close-btn {
        top: 10px;
        right: 15px;
        background: var(--tj-color-common-white);
        color: var(--tj-color-theme-primary);
        border: 1px solid var(--tj-color-theme-primary);
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: background .2s ease;
    }

    .close-btn:hover {
        background: var(--tj-color-theme-primary);
        color: var(--tj-color-common-white);
        border: none;
    }


    /* ===== MDB FRAME EFFECT ===== */
    .modal-content::before,
    .modal-content::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 12px;
        border: 3px solid var(--tj-color-theme-primary);
        opacity: 0;
        transform: scale(0.8);
        transition: all .35s ease;
        pointer-events: none;
    }

    .modal.show .modal-content::before,
    .modal.show .modal-content::after {
        opacity: 1;
        transform: scale(1);
    }

    /* ===== When active ===== */
    .modal.show {
        visibility: visible;
        opacity: 1;
        transform: translate(-50%, -50%);
        display: block;
    }

    #overlay.show {
        visibility: visible;
        opacity: 1;
    }
</style>
<?php
if (isset($_POST['career-submit'])) {
    $name = $_POST['cr_name'];
    $email = $_POST['cr_email'];
    $phone = $_POST['cr_phone'];
    $experience = $_POST['cr_experience'];
    $position = $_POST['cr_position'];
    $message = $_POST['cr_cover_letter'];

    $target_dir = "career/";
    $original_name = pathinfo($_FILES["resume"]["name"], PATHINFO_FILENAME);
    $extension = strtolower(pathinfo($_FILES["resume"]["name"], PATHINFO_EXTENSION));
    $original_name = preg_replace("/[^a-zA-Z0-9_-]/", "", $original_name);
    $random_number = rand(1000, 9999);
    $resume = $original_name . '_' . $random_number . '.' . $extension;
    $target_file = $target_dir . $original_name . '_' . $random_number . '.' . $extension;
    $fileType = $extension;
    $uploadOk = 1;

    if ($fileType != "doc" && $fileType != "pdf" && $fileType != "docx") {
        modal("Sorry, only DOC, DOCX, and PDF files are allowed.");
        $uploadOk = 0;
    }

    // Check file size (5MB limit)
    if ($_FILES["resume"]["size"] > 5000000) {
        modal("Sorry, your file is too large.");
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        modal("Sorry, your file was not uploaded.");
    } else {
        if (move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file)) {
        } else {
            modal("Sorry, there was an error uploading your file.");
        }
    }
    if ($uploadOk == 1) {
        $career_request = $cn->insertdb("INSERT INTO `tbl_career_info`(cname,cemail,cphone,cexperience,capply,cresume,cmsg) VALUES('" . $name . "','" . $email . "','" . $phone . "','" . $experience . "','" . $position . "','" . $resume . "','" . $message . "')");

        if ($career_request) {
            modal("Request Submitted Successfully");
        } else {
            modal("Request Not Submitted. Try Again!");
        }
    }
}

// Modal function
function modal($message)
{ ?>
    <div id="overlay" class="show"></div>
    <div id="frameModal" class="modal show">
        <div class="modal-content">
            <p><?php echo $message; ?></p>
            <button class="close-btn" onclick="
                document.getElementById('frameModal').classList.remove('show');
                document.getElementById('overlay').classList.remove('show');
            ">Close</button>
        </div>
    </div>
<?php } ?>
<script>
    document.addEventListener("click", function(e) {
        const modal = document.getElementById("frameModal");
        const overlay = document.getElementById("overlay");
        const modalBox = document.querySelector("#frameModal .modal-content");

        // Close when clicking anywhere except modal box
        if (modal.classList.contains("show") && !modalBox.contains(e.target)) {
            modal.classList.remove("show");
            overlay.classList.remove("show");
        }
    });
</script>