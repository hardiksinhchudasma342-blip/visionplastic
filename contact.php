<?php
$page_id = 7;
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
    $contact_details_query = $cn->selectdb("SELECT * FROM `tbl_contact` WHERE con_id=1");
    if ($cn->numRows($contact_details_query) > 0) {
        $contact_details = $cn->fetchAssoc($contact_details_query);
        $contact_emails = array_filter(explode(",", $contact_details['email']));
        $contact_numbers = array_filter(explode(",", $contact_details['contact_no']));
    ?>
        <!-- start: Contact Top Section -->
        <div class="tj-contact-area section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading text-center">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-box"></i>Contact info</span>
                            <h2 class="sec-title title-anim"><span>Reach</span> Out to Us</h2>
                        </div>
                    </div>
                </div>
                <div class="row row-gap-4">
                    <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".5s">
                            <div class="contact-icon">
                                <i class="tji-envelop"></i>
                            </div>
                            <h3 class="contact-title">Email us</h3>
                            <ul class="contact-list">
                                <?php foreach ($contact_emails as $e) { ?>
                                    <li><a href="mailto:<?php echo $e; ?>"><?php echo $e; ?></a></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".3s">
                            <div class="contact-icon">
                                <i class="tji-location-3"></i>
                            </div>
                            <h3 class="contact-title">Our Location</h3>
                            <?php echo $contact_details['contact_desc']; ?>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".7s">
                            <div class="contact-icon">
                                <i class="tji-phone"></i>
                            </div>
                            <h3 class="contact-title">Call us</h3>
                            <ul class="contact-list">
                                <?php foreach ($contact_numbers as $number) { ?>
                                    <li><a href="tel:<?php echo str_replace(" ", "", $number); ?>"><?php echo $number; ?></a></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end: Contact Top Section -->


        <!-- start: Contact Section -->
        <section class="tj-contact-section-2 section-bottom-gap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="contact-form wow fadeInUp" data-wow-delay=".1s">
                            <?php
                            $contact_title_query = $cn->selectdb("SELECT page_name FROM `tbl_page` WHERE page_id=37");
                            if ($cn->numRows($contact_title_query) > 0) {
                                $contact_title = $cn->fetchAssoc($contact_title_query);
                            ?>
                                <h3 class="title"><?php echo $contact_title['page_name']; ?></h3>
                            <?php } ?>
                            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="text" name="conName" placeholder="Full Name*" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="email" name="conEmail" placeholder="Email Address*" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="tel" name="conPhone" placeholder="Phone number*" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="tel" name="conSubject" placeholder="Subject*" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-input message-input">
                                            <textarea name="conMessage" id="message" placeholder="Type message*" required></textarea>
                                        </div>
                                    </div>
                                    <div class="submit-btn">
                                        <button class="tj-primary-btn" name="contact-submit" type="submit">
                                            <span class="btn-text"><span>Submit Now</span></span>
                                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="map-area wow fadeInUp" data-wow-delay=".3s">
                            <?php echo $contact_details['maptag']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Contact Section -->

    <?php } ?>

</main>

<?php include "footer.php" ?>
<style>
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

    .contact-item.style-2 {
        height: 350px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
</style>
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "phpmailer/src/PHPMailer.php";
require "phpmailer/src/SMTP.php";
require "phpmailer/src/Exception.php";

if (isset($_POST['contact-submit'])) {
    $name = $_POST['conName'];
    $email = $_POST['conEmail'];
    $phone = $_POST['conPhone'];
    $subject = $_POST['conSubject'];
    $message = $_POST['conMessage'];

    // Insert into the database
    $cn->insertdb("INSERT INTO `tbl_contactdetails` (
            `contact_name`, 
            `email`, 
            `phone`, 
            `subject`,
            `message`
        ) VALUES (
            '" . $name . "', 
            '" . $email . "', 
            '" . $phone . "', 
            '" . $subject . "',
            '" . $message . "')");

    // Prepare to send the email
    $sender_query = $cn->selectdb("SELECT email FROM `tbl_contact` WHERE con_id=1");
    $sender = $cn->fetchAssoc($sender_query);
    $to = array_filter(explode(",", $sender['email']))[0];

    // SMTP Credentials
    $username = "harsh0.iced@gmail.com";
    $password = "jqra iweq funs vxbf"; // Use Gmail App Password

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 0; // 2 for verbose debug
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $username;
        $mail->Password   = $password;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('harsh0.iced@gmail.com', 'Website Contact');
        // $mail->addAddress($to);
        $mail->addAddress("harsh0.iced@gmail.com");

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Contact-Us Mail - " . $name;
        $body = "<html><head><title>Contact Details</title></head><body><p><table>
        <tr><td><strong>Name:</strong></td><td>$name</td></tr>
        <tr><td><strong>Email:</strong></td><td>$email</td></tr>
        <tr><td><strong>Phone:</strong></td><td>$phone</td></tr>
        <tr><td><strong>Message:</strong></td><td>$message</td></tr>
        </table></p></body></html>";

        $mail->Body = $body;

        $mail->send();

        modal("Request submited and mail send successfully");
    } catch (Exception $e) {
        modal("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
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