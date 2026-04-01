<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "smtp/vendor/autoload.php"; 
include "header.php"; // Database connection included here ($conn)

// Get order ID from the request
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0; 

// If no order ID provided, exit with error
if ($order_id <= 0) {
    die("Error: Order ID not provided.");
}

// --- Fetch order details from database ---
$order_query = "SELECT o.*, u.user_name, u.phone_number, u.email, c.name as product_name, c.description as product_description
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                LEFT JOIN combo c ON o.combo_id = c.id 
                WHERE o.id = $order_id";

$order_result = mysqli_query($conn, $order_query);
if (!$order_result || mysqli_num_rows($order_result) == 0) {
    die("Error: Order not found.");
}

$order_data = mysqli_fetch_assoc($order_result);

// --- Fetch shipping address details ---
$address_query = "SELECT a.* FROM address a
                  WHERE a.user_id = {$order_data['user_id']}
                  ORDER BY a.id DESC
                  LIMIT 1";

$address_result = mysqli_query($conn, $address_query);
$address_data = $address_result ? mysqli_fetch_assoc($address_result) : null;

// --- Data Preparation ---
$invoice_no = "dasj" . str_pad($order_id, 6, '0', STR_PAD_LEFT);
$order_date_raw = isset($order_data['created_at']) ? $order_data['created_at'] : date('Y-m-d H:i:s');
$order_date_fmt = date('d-m-Y H:i:s', strtotime($order_date_raw));

$cust_name = $order_data['user_name'];
$cust_email = $order_data['email'];
$cust_addr = $address_data ? $address_data['address'] . ", " . $address_data['city'] . ", " . $address_data['state'] . ", " . $address_data['pin_code'] : "N/A";
$state_code = "29 Karnataka"; 

// Price Logic
$product_price = (float)$order_data['combo_price'];
$discount = 0.00; 
$other_charges = 0.00; 
$taxable_value = $product_price - $discount;
$total_amount = $taxable_value + $other_charges;

// --- Email Body Construction ---
$message = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; line-height: 1.4; }
        .invoice-box { max-width: 850px; margin: auto; padding: 10px; border: 1px solid #eee; }
        .top-table { width: 100%; margin-bottom: 20px; }
        .top-table td { vertical-align: top; }
        .address-box { width: 50%; }
        .invoice-details { width: 50%; text-align: right; }
        .main-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 5px; text-align: left; }
        .main-table th { background-color: #fff; font-weight: bold; }
        .text-bold { font-weight: bold; }
        .footer-section { margin-top: 20px; }
        .terms { list-style-type: none; padding: 0; font-size: 12px; }
        .terms li::before { content: "• "; font-weight: bold; }
        .logo { width: 150px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="top-table">
            <tr>
                <td class="address-box">
                    <img src="https://eliteworldpro.com/assets/imgs/logo/Header%20Logo.png" class="logo" alt="Logo"><br>
                    <span class="text-bold">BILL TO:</span><br>
                    <span class="text-bold">' . $cust_name . '</span><br>
                    ' . $cust_addr . '<br>
                    Place of Supply : ' . $state_code . '
                    <br><br>
                    <span class="text-bold">SHIP TO:</span><br>
                    <span class="text-bold">' . $cust_name . '</span><br>
                    ' . $cust_addr . '
                </td>
                <td class="invoice-details">
                    <h2 style="margin:0;">Tax Invoice</h2>
                    <p style="margin:0;">Original For Recipient</p>
                    <br><br>
                    <table style="width:100%; border-collapse: collapse;">
                        <tr>
                            <td style="text-align:right; padding-right:10px;">Order Number</td>
                            <td style="text-align:left;" class="text-bold">' . $order_id . '202035903488</td>
                        </tr>
                        <tr>
                            <td style="text-align:right; padding-right:10px;">Invoice Number</td>
                            <td style="text-align:left;" class="text-bold">' . $invoice_no . '</td>
                        </tr>
                        <tr>
                            <td style="text-align:right; padding-right:10px;">Order Date</td>
                            <td style="text-align:left;">' . $order_date_fmt . '</td>
                        </tr>
                        <tr>
                            <td style="text-align:right; padding-right:10px;">Invoice Date</td>
                            <td style="text-align:left;">' . $order_date_fmt . '</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="main-table">
            <thead>
                <tr>
                    <th style="width:5%;">SN.</th>
                    <th style="width:45%;">Description</th>
                    <th style="width:15%;">HSN</th>
                    <th style="width:10%;">Qty.</th>
                    <th style="width:25%;">Total Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>' . $order_data['product_name'] . '</td>
                    <td>060120</td>
                    <td>1</td>
                    <td>Rs.' . number_format($taxable_value, 2) . '</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>OTHER CHARGES</td>
                    <td>060120</td>
                    <td>NA</td>
                    <td>Rs.' . number_format($other_charges, 2) . '</td>
                </tr>
                <tr class="text-bold">
                    <td colspan="4" style="text-align:right;">Grand Total</td>
                    <td>Rs.' . number_format($total_amount, 2) . '</td>
                </tr>
            </tbody>
        </table>

        <div class="footer-section">
            <p class="text-bold" style="font-size:14px; margin-bottom:5px;">Sold By : ROYS EMIPRE PRIVATE LIMITED</p>
            <p style="margin:0;"># 46, 3rd Floor, Galaxy Mall JC Nagar Hubli - 580020 Karanataka.</p>
            <p class="text-bold" style="margin:0;">GSTIN : 29AANCR6541B1Z8</p>
            
            <br>
            <h3 style="border-bottom:1px solid #000; display:inline-block; margin-bottom:5px;">Terms & Conditions</h3>
            <ul class="terms">
                <li>This is a computer generated invoice and does not required signature</li>
                <li>Subject to Hubbali Jurisdiction</li>
            </ul>
        </div>
    </div>
</body>
</html>';

// --- SMTP Logic ---
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.hostinger.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@eliteworldpro.com';
    $mail->Password   = 'Roys@369'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('info@eliteworldpro.com', 'Elite World');
    $mail->addAddress($cust_email); 
    $mail->addAddress("shanal.shivam.omar1@gmail.com"); 

    $mail->isHTML(true);
    $mail->Subject = "Tax Invoice for Order #{$order_id}";
    $mail->Body    = $message;

    if($mail->send()) {
        // Redirection via JavaScript
        echo '<script type="text/javascript">';
        echo 'window.location.href = "https://eliteworldpro.com/banner_crud.php?view=orders";';
        echo '</script>';
    }

} catch (Exception $e) {
    // Redirection via JavaScript
        echo '<script type="text/javascript">';
        echo 'window.location.href = "https://eliteworldpro.com/banner_crud.php?view=orders";';
        echo '</script>';
}
?>