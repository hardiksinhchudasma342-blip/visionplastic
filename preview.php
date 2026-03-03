<?php
// Load template
$template = file_get_contents("boss/mail.php");

// Replace placeholders for testing
$template = str_replace("title_here", "Test Blog Title", $template);
$template = str_replace("desc_here", "This is a sample description for testing the email layout.", $template);
$template = str_replace("images/img-01.jpg", "https://via.placeholder.com/600x300", $template);
$template = str_replace("link_here", "#", $template);
$template = str_replace("current_year_here", date("Y"), $template);

// Show the rendered email in browser
echo $template;
