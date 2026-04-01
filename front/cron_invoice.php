<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Use absolute paths for Cron reliability on Hostinger
$base_path = __DIR__; 
require "$base_path/smtp/vendor/autoload.php"; 
include "$base_path/header.php"; // This file must contain your $conn variable

// 1. Fetch up to 5 unsent orders to prevent server timeout
$query = "SELECT o.id FROM orders o WHERE o.invoice_sent = 0 LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $order_id = $row['id'];

        // 2. Fetch full order, user, and product details
        $order_query = "SELECT o.*, u.user_name, u.phone_number, u.email, c.name as product_name, c.description as product_description, u.id as user_uid
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        LEFT JOIN combo c ON o.combo_id = c.id 
                        WHERE o.id = $order_id";

        $order_res = mysqli_query($conn, $order_query);
        $order_data = mysqli_fetch_assoc($order_res);

        if (!$order_data) continue;

        // 3. Fetch shipping address
        $address_query = "SELECT a.* FROM address a WHERE a.user_id = {$order_data['user_uid']} ORDER BY a.id DESC LIMIT 1";
        $address_result = mysqli_query($conn, $address_query);
        $address_data = mysqli_fetch_assoc($address_result);

        // --- Data Formatting ---
        $invoice_no = "INV" . date('Y') . str_pad($order_id, 6, '0', STR_PAD_LEFT);
        $order_date = date('d-m-Y', strtotime($order_data['created_at']));
        $cust_name = $order_data['user_name'];
        $cust_phone = $order_data['phone_number'];
        $cust_email = $order_data['email'];
        $cust_addr = $address_data ? $address_data['address'] . ", " . $address_data['pin_code'] : "N/A";
        
        $product_name = $order_data['product_name'];
        $product_price = $order_data['combo_price'];
        $quantity = 1;

        // --- Calculations ---
        $gross_amount = $product_price;
        $taxable_value = $gross_amount / 1.18;
        $sgst = $taxable_value * 0.09;
        $cgst = $taxable_value * 0.09;
        $total_amount = $gross_amount;

        // --- Email Body Construction ---
        $message = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 0; }
                .wrapper { width: 100%; max-width: 800px; margin: 20px auto; border: 1px solid #ccc; padding: 20px; }
                .header-table { width: 100%; border-bottom: 2px solid #000; margin-bottom: 10px; }
                .invoice-title { text-align: center; font-size: 18px; font-weight: bold; text-transform: uppercase; }
                .info-section { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
                .info-section td { vertical-align: top; width: 33.33%; padding: 5px; line-height: 1.4; }
                .product-table { width: 100%; border-collapse: collapse; border-bottom: 2px solid #000; }
                .product-table th { background: #f2f2f2; border-bottom: 1px solid #ddd; padding: 8px; text-align: left; font-size: 11px; }
                .product-table td { padding: 10px 8px; border-bottom: 1px solid #eee; font-size: 11px; vertical-align: top; }
                .bold { font-weight: bold; }
                .right { text-align: right; }
                .total-row { background: #fff; font-weight: bold; }
                .grand-total { font-size: 16px; padding: 15px; text-align: right; }
            </style>
        </head>
        <body>
            <div class="wrapper">
                <table class="header-table">
                    <tr>
                        <td>
                            <img src="https://eliteworldpro.com/assets/imgs/logo/Header%20Logo.png" style="width:120px;"><br>
                            <span class="bold">Sold By: Roys Empire Pvt Ltd</span><br>
                            <span style="font-size:10px;"># 46, 3rd Floor, Galaxy Mall, J C Nagar, Hubali - 580020<br>
                            <span class="bold">GSTIN - 29AANCR6541B1Z8</span></span>
                        </td>
                        <td class="right" style="vertical-align: top;">
                            <div style="border: 1px dashed #333; padding: 5px; display: inline-block;">
                                Invoice Number <span class="bold"># ' . $invoice_no . '</span>
                            </div>
                        </td>
                    </tr>
                </table>
                <div class="invoice-title">Tax Invoice</div>
                <table class="info-section">
                    <tr>
                        <td><span class="bold">Order ID: ' . $order_id . '</span><br>Order Date: ' . $order_date . '<br>PAN: AANCR6541B</td>
                        <td><span class="bold">Bill To</span><br>' . $cust_name . '<br>' . $cust_addr . '<br>Phone: ' . $cust_phone . '</td>
                        <td><span class="bold">Ship To</span><br>' . $cust_name . '<br>' . $cust_addr . '<br>Phone: ' . $cust_phone . '</td>
                    </tr>
                </table>
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Product</th><th>Qty</th><th>Gross Amt</th><th>Taxable</th><th>SGST</th><th>CGST</th><th class="right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>' . $product_name . '</td>
                            <td>' . $quantity . '</td>
                            <td>' . number_format($gross_amount, 2) . '</td>
                            <td>' . number_format($taxable_value, 2) . '</td>
                            <td>' . number_format($sgst, 2) . '</td>
                            <td>' . number_format($cgst, 2) . '</td>
                            <td class="bold right">' . number_format($total_amount, 2) . '</td>
                        </tr>
                    </tbody>
                </table>
                <div class="grand-total">Grand Total: <span class="bold">₹ ' . number_format($total_amount, 2) . '</span></div>
            </div>
        </body>
        </html>';

        // --- SMTP Execution ---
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

            if ($mail->send()) {
                // Update DB so we don't send it again
                mysqli_query($conn, "UPDATE orders SET invoice_sent = 1 WHERE id = $order_id");
                echo "SUCCESS: Invoice sent for Order #$order_id\n";
            }
        } catch (Exception $e) {
            echo "FAILED: Order #$order_id. Mailer Error: {$mail->ErrorInfo}\n";
        }
    }
} else {
    echo "No new orders to process.\n";
}
?>