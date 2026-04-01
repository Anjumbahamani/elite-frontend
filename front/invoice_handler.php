<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "smtp/vendor/autoload.php"; 
include "header.php"; // Database connection included here ($conn)

/**
 * Function to send invoice for a newly created order
 * @param int $order_id The ID of the newly created order
 */
function sendInvoiceForOrder($order_id) {
    global $conn;
    
    // --- Fetch order details from database ---
    $order_query = "SELECT o.*, u.user_name, u.phone_number, u.email, c.name as product_name, c.description as product_description
                    FROM orders o 
                    LEFT JOIN users u ON o.user_id = u.id 
                    LEFT JOIN combo c ON o.combo_id = c.id 
                    WHERE o.id = $order_id";

    $order_result = mysqli_query($conn, $order_query);
    if (!$order_result || mysqli_num_rows($order_result) == 0) {
        error_log("Error: Order not found for ID: $order_id");
        return false;
    }

    $order_data = mysqli_fetch_assoc($order_result);

    // --- Fetch shipping address details ---
    $address_query = "SELECT a.* FROM address a
                     WHERE a.user_id = {$order_data['user_id']}
                     ORDER BY a.id DESC
                     LIMIT 1";

    $address_result = mysqli_query($conn, $address_query);
    $address_data = $address_result ? mysqli_fetch_assoc($address_result) : null;

    // --- Generate dynamic invoice number as per image ---
    $invoice_no = "dasj" . str_pad($order_id, 6, '0', STR_PAD_LEFT);

    // --- Format order date ---
    $order_date = date('d-m-Y H:i:s', strtotime($order_data['created_at']));

    // --- Customer details ---
    $cust_name = $order_data['user_name'];
    $cust_email = $order_data['email'];

    // --- Address details ---
    $cust_addr = "N/A";
    if ($address_data) {
        $cust_addr = $address_data['address'] . ", " . $address_data['pin_code'];
    }

    // --- Product details ---
    $product_name = $order_data['product_name'];
    $quantity = 1; 
    $product_price = (float)$order_data['combo_price'];
    
    // Logic for design-specific rows
    $discount = 0.00; // Adjust if database has discount
    $other_charges = 0.00; // Shipping/Handling
    $taxable_value = $product_price - $discount;
    $total_amount = $taxable_value + $other_charges;

    // --- Email Body Construction (REDESIGNED TO MATCH IMAGE) ---
    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; color: #000; margin: 0; padding: 0; }
            .wrapper { width: 100%; max-width: 850px; margin: 20px auto; padding: 10px; }
            
            .header-info { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            .header-info td { vertical-align: top; width: 50%; }
            
            .invoice-meta { text-align: right; }
            .invoice-meta table { width: 100%; border-collapse: collapse; }
            .invoice-meta td { padding: 2px 0; font-size: 11px; }

            .main-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
            .main-table th, .main-table td { border: 1px solid #000; padding: 6px; text-align: left; }
            .main-table th { background: #fff; font-weight: bold; }

            .bold { font-weight: bold; }
            .right { text-align: right; }
            
            .footer-box { margin-top: 30px; }
            .terms-list { list-style: none; padding: 0; margin: 10px 0; font-size: 12px; }
            .terms-list li::before { content: "• "; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="wrapper">
            <table class="header-info">
                <tr>
                    <td>
                        <span class="bold">BILL TO:</span><br>
                        <span class="bold">' . $cust_name . '</span><br>
                        ' . $cust_addr . '<br>
                        Place of Supply : 29 Karnataka
                        <br><br>
                        <span class="bold">SHIP TO:</span><br>
                        <span class="bold">' . $cust_name . '</span><br>
                        ' . $cust_addr . '
                    </td>
                    <td class="invoice-meta">
                        <div class="right">
                            <h2 style="margin: 0; font-size: 18px;">Tax Invoice</h2>
                            <p style="margin: 0 0 20px 0;">Original For Recipient</p>
                            
                            <table style="float: right; width: auto;">
                                <tr>
                                    <td class="right" style="padding-right: 15px;">Order Number</td>
                                    <td class="bold">' . $order_id . '202035903488</td>
                                </tr>
                                <tr>
                                    <td class="right" style="padding-right: 15px;">Invoice Number</td>
                                    <td class="bold">' . $invoice_no . '</td>
                                </tr>
                                <tr>
                                    <td class="right" style="padding-right: 15px;">Order Date</td>
                                    <td>' . $order_date . '</td>
                                </tr>
                                <tr>
                                    <td class="right" style="padding-right: 15px;">Invoice Date</td>
                                    <td>' . $order_date . '</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="main-table">
                <thead>
                    <tr>
                        <th style="width: 4%;">SN.</th>
                        <th style="width: 25%;">Description</th>
                        <th style="width: 10%;">HSN</th>
                        <th style="width: 5%;">Qty.</th>
                        <th style="width: 10%;">Gross Amount</th>
                        <th style="width: 10%;">Discount</th>
                        <th style="width: 12%;">Taxable Value</th>
                        <th style="width: 14%;">Taxes</th>
                        <th style="width: 10%;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>' . $product_name . '</td>
                        <td>060120</td>
                        <td>' . $quantity . '</td>
                        <td>Rs.' . number_format($product_price, 2) . '</td>
                        <td>Rs.' . number_format($discount, 2) . '</td>
                        <td>Rs.' . number_format($taxable_value, 2) . '</td>
                        <td>IGST @ 0.0% :Rs.0.00</td>
                        <td>Rs.' . number_format($taxable_value, 2) . '</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>OTHER CHARGES</td>
                        <td>060120</td>
                        <td>NA</td>
                        <td>Rs.' . number_format($other_charges, 2) . '</td>
                        <td>0</td>
                        <td>Rs.' . number_format($other_charges, 2) . '</td>
                        <td>IGST @ 0.0% :Rs.0.00</td>
                        <td>Rs.' . number_format($other_charges, 2) . '</td>
                    </tr>
                    <tr class="bold">
                        <td colspan="7">Total</td>
                        <td>Rs.0.00</td>
                        <td>Rs.' . number_format($total_amount, 2) . '</td>
                    </tr>
                </tbody>
            </table>

            <div class="footer-box">
                <p class="bold" style="font-size: 13px; margin: 0;">Sold By : ROYS EMIPRE PRIVATE LIMITED</p>
                <p style="margin: 3px 0;"># 46, 3rd Floor, Galaxy Mall JC Nagar Hubli - 580020 Karanataka.</p>
                <p class="bold" style="margin: 0;">GSTIN : 29AANCR6541B1Z8</p>
                
                <br>
                <h3 style="border-bottom: 1px solid #000; display: inline-block; margin-bottom: 5px; font-size: 14px;">Terms & Conditions</h3>
                <ul class="terms-list">
                    <li>This is a computer generated invoice and does not required signature</li>
                    <li>Subject to Hubbali Jurisdiction</li>
                </ul>
            </div>
        </div>
    </body>
    </html>';

    // --- SMTP Logic ---
    try {
        $mail = new PHPMailer(true);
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

        $mail->send();
        error_log("Invoice sent successfully for order ID: $order_id");
        return true;
    } catch (Exception $e) {
        error_log("Error sending invoice for order ID $order_id: {$mail->ErrorInfo}");
        return false;
    }
}

// Manual testing trigger
if (isset($_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
    if (sendInvoiceForOrder($order_id)) {
        echo '✅ Professional Invoice sent successfully.';
    } else {
        echo '❌ Failed to send invoice. Check error logs for details.';
    }
}
?>