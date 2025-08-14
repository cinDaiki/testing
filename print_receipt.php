<?php
require_once 'config.php';

// Get the claim ID from the URL
$claim_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// If no claim ID is provided, show a list of available claims
if ($claim_id === 0) {
    $query = "SELECT ac.claim_id, ac.receipt_number, a.auction_title 
              FROM auction_claims ac 
              JOIN auction a ON ac.auction_id = a.auction_id 
              ORDER BY ac.claim_date DESC";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        echo "<h2>Available Claims</h2>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Claim ID</th><th>Receipt Number</th><th>Auction Title</th><th>Action</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['claim_id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['receipt_number']) . "</td>";
            echo "<td>" . htmlspecialchars($row['auction_title']) . "</td>";
            echo "<td><a href='#' onclick='printReceipt(" . $row['claim_id'] . ")'>Print Receipt</a></td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<script>
            function printReceipt(claimId) {
                window.open('print_receipt.php?id=' + claimId, '_blank');
            }
        </script>";
        exit;
    } else {
        die("No claims found in the database. Please make sure the auction_claims table has data.");
    }
}

// Fetch claim details
$query = "
    SELECT ac.*, a.auction_title, u.first_name, u.last_name
    FROM auction_claims ac
    JOIN auction a ON ac.auction_id = a.auction_id
    JOIN users u ON ac.user_id = u.user_id
    WHERE ac.claim_id = ?
";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $claim_id);
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}

$result = $stmt->get_result();
$claim = $result->fetch_assoc();

if (!$claim) {
    die("Invalid claim ID. Please check the URL and make sure you're using a valid claim ID.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claim Receipt - <?php echo htmlspecialchars($claim['receipt_number']); ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 20px;
                font-family: Arial, sans-serif;
            }
            .receipt {
                border: none !important;
            }
        }
        .receipt {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 2px solid #000;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .receipt-details {
            margin-bottom: 20px;
        }
        .receipt-footer {
            margin-top: 30px;
            text-align: center;
            border-top: 2px solid #000;
            padding-top: 20px;
        }
        .important-note {
            background-color: #fff3cd;
            padding: 15px;
            border-left: 4px solid #ffc107;
            margin: 20px 0;
        }
        .btn {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h1>AUCTION CLAIM RECEIPT</h1>
            <h2>Receipt Number: <?php echo htmlspecialchars($claim['receipt_number']); ?></h2>
        </div>
        
        <div class="receipt-details">
            <h3>Item Details</h3>
            <p><strong>Auction Title:</strong> <?php echo htmlspecialchars($claim['auction_title']); ?></p>
            <p><strong>Claim Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($claim['claim_date'])); ?></p>
        </div>

        <div class="receipt-details">
            <h3>Claim Information</h3>
            <p><strong>Claim Location:</strong> <?php echo htmlspecialchars($claim['claim_location']); ?></p>
            <p><strong>Map:</strong> <a href="https://maps.app.goo.gl/mw1Ln7LVvPL3wti98" target="_blank">View Location on Google Maps</a></p>
        </div>

        <div class="important-note">
            <h3>Important Notes:</h3>
            <p><?php echo nl2br(htmlspecialchars($claim['claim_instructions'])); ?></p>
        </div>

        <div class="receipt-footer">
            <p>This receipt is valid for claiming the item within 30 days from the auction end date.</p>
            <p>Please bring a valid ID when claiming your item.</p>
            <p>Generated on: <?php echo date('F j, Y, g:i a'); ?></p>
        </div>
    </div>

    <div class="text-center mt-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
        <a href="javascript:window.close()" class="btn btn-secondary">Close</a>
    </div>

    <script>
        // Automatically trigger print dialog when page loads
        window.onload = function() {
            window.print();
            // Close the window after printing (optional)
            setTimeout(function() {
                window.close();
            }, 1000);
        };
    </script>
</body>
</html> 