<?php
include "dba.php";

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if ($order_id <= 0) die("Error: Invalid Order ID.");

// --- Fetch Data (Same logic as your invoice.php) ---
$order_query = "SELECT o.*, u.user_name, u.phone_number, u.email, c.name as product_name, c.description as product_description
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                LEFT JOIN combo c ON o.combo_id = c.id 
                WHERE o.id = $order_id";

$order_result = mysqli_query($conn, $order_query);
$order_data = mysqli_fetch_assoc($order_result);

$address_query = "SELECT a.* FROM address a WHERE a.user_id = {$order_data['user_id']} ORDER BY a.id DESC LIMIT 1";
$address_result = mysqli_query($conn, $address_query);
$address_data = mysqli_fetch_assoc($address_result);

$invoice_no = "dasj" . str_pad($order_id, 6, '0', STR_PAD_LEFT);
$order_date_fmt = date('d-m-Y H:i:s', strtotime($order_data['created_at']));
$cust_addr = $address_data ? $address_data['address'] . ", " . $address_data['city'] . ", " . $address_data['state'] . ", " . $address_data['pin_code'] : "N/A";

$product_price = (float)$order_data['combo_price'];
$taxable_value = $product_price;
$total_amount = $taxable_value;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $invoice_no ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 0; }
        .invoice-box { max-width: 850px; margin: 20px auto; padding: 20px; border: 1px solid #eee; background: #fff; }
        .print-bar { background: #333; color: #fff; padding: 10px; text-align: center; position: sticky; top: 0; }
        .btn-print { background: #ffc107; border: none; padding: 8px 20px; cursor: pointer; font-weight: bold; border-radius: 4px; }
        
        /* Your existing invoice styles */
        .top-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .address-box { width: 50%; vertical-align: top; }
        .invoice-details { width: 50%; text-align: right; vertical-align: top; }
        .main-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .text-bold { font-weight: bold; }
        .logo { width: 150px; margin-bottom: 10px; }

        @media print {
            .print-bar { display: none; }
            .invoice-box { border: none; margin: 0; padding: 0; width: 100%; }
            body { background: #fff; }
        }
    </style>
</head>
<body>

<div class="print-bar">
    <span>Viewing Invoice for Order #<?= $order_id ?></span>
    <button class="btn-print" onclick="window.print()">Click to Print / Save as PDF</button>
</div>

<div class="invoice-box">
    <table class="top-table">
        <tr>
            <td class="address-box">
                <img src="https://eliteworldpro.com/assets/imgs/logo/Header%20Logo.png" class="logo" alt="Logo"><br>
                <span class="text-bold">BILL TO:</span><br>
                <span class="text-bold"><?= $order_data['user_name'] ?></span><br>
                <?= $cust_addr ?><br>
                Place of Supply : 29 Karnataka
                <br><br>
                <span class="text-bold">SHIP TO:</span><br>
                <span class="text-bold"><?= $order_data['user_name'] ?></span><br>
                <?= $cust_addr ?>
            </td>
            <td class="invoice-details">
                <h2 style="margin:0;">Tax Invoice</h2>
                <p style="margin:0;">Original For Recipient</p>
                <br>
                <table style="width:100%; border-collapse: collapse;">
                    <tr><td align="right">Order Number:</td><td align="left" class="text-bold"><?= $order_id ?></td></tr>
                    <tr><td align="right">Invoice Number:</td><td align="left" class="text-bold"><?= $invoice_no ?></td></tr>
                    <tr><td align="right">Order Date:</td><td align="left"><?= $order_date_fmt ?></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th>SN.</th>
                <th>Description</th>
                <th>HSN</th>
                <th>Qty.</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><?= $order_data['product_name'] ?></td>
                <td>060120</td>
                <td>1</td>
                <td>Rs.<?= number_format($taxable_value, 2) ?></td>
            </tr>
            <tr class="text-bold">
                <td colspan="4" align="right">Grand Total</td>
                <td>Rs.<?= number_format($total_amount, 2) ?></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:30px;">
        <p class="text-bold">Sold By : ROYS EMIPRE PRIVATE LIMITED</p>
        <p># 46, 3rd Floor, Galaxy Mall JC Nagar Hubli - 580020 Karnataka.</p>
        <p class="text-bold">GSTIN : 29AANCR6541B1Z8</p>
        <br>
        <p class="text-bold">Terms & Conditions:</p>
        <ul style="padding-left:15px;">
            <li>This is a computer generated invoice and does not required signature</li>
            <li>Subject to Hubbali Jurisdiction</li>
        </ul>
    </div>
</div>

</body>
</html>