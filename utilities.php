<?php

require 'includes/PHPMailer.php';
require 'includes/SMTP.php';
require 'includes/Exception.php';

// Define namespaces
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Mail function: sends an email
function sendmail($recipient, $subject, $content) {
    $mail = new PHPMailer(true); // Enable exception handling

    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;
        
        // Use environment variables for security
        $mail->Username = getenv('SMTP_USERNAME'); 
        $mail->Password = getenv('SMTP_PASSWORD');
        
        $mail->Subject = $subject;
        $mail->setFrom("noreply4auction@gmail.com");
        $mail->isHTML(true);
        $mail->Body = $content;
        $mail->addAddress($recipient);

        $mail->send();
        echo "Email Sent!";
    } catch (Exception $e) {
        echo "Email Error: {$mail->ErrorInfo}";
    }

    $mail->ClearAddresses(); // Proper way to clear recipients
}

// Helper function to display time remaining
function display_time_remaining($interval) {
    if ($interval->days == 0 && $interval->h == 0) {
        return $interval->format('%im %Ss'); // Mins + Secs
    } elseif ($interval->days == 0) {
        return $interval->format('%hh %im'); // Hrs + Mins
    } else {
        return $interval->format('%ad %hh'); // Days + Hrs
    }
}

// Prints an auction listing
function print_listing_li($item_id, $title, $desc, $price, $num_bids, $end_time) {
    // Ensure $end_time is a DateTime object
    if (!$end_time instanceof DateTime) {
        $end_time = new DateTime($end_time);
    }

    // Truncate long descriptions
    $desc_shortened = (strlen($desc) > 250) ? substr($desc, 0, 250) . '...' : $desc;

    // Fix bid language
    $bid = ($num_bids == 1) ? ' bid' : ' bids';

    // Calculate time remaining
    $now = new DateTime();
    $time_remaining = ($now > $end_time) 
        ? 'This auction has ended' 
        : display_time_remaining(date_diff($now, $end_time)) . ' remaining';

    // Print HTML listing
    echo '
    <li class="list-group-item d-flex justify-content-between">
        <div class="p-2 mr-5">
            <h5><a href="listing.php?item_id=' . htmlspecialchars($item_id) . '">' . htmlspecialchars($title) . '</a></h5>
            ' . htmlspecialchars($desc_shortened) . '
        </div>
        <div class="text-center text-nowrap">
            <span style="font-size: 1.5em">₱' . number_format($price, 2) . '</span><br/>
            ' . $num_bids . $bid . '<br/>
            ' . $time_remaining . '
        </div>
    </li>';
}

?>
