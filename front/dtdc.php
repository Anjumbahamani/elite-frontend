<?php

/**
 * Sync Website Order with DTDC API v2.0
 * Updated with Elite World Warehouse Credentials
 */

function syncOrderWithDTDC($orderData) {
    // API Configuration
    $apiKey = "d1a2985ad282f50fad7fc1bb8587bb"; 
    
    // API Endpoint (Staging/Demo - Change to production URL when live)
    $apiUrl = "https://dtdcapi.shipsy.io/api/customer/integration/consignment/softdata"; 

    // Prepare Request Body
    $payload = [
        "consignments" => [
            [
                "customer_code" => "BO13242",
                "service_type_id" => "B2C PRIORITY", // Or "B2C SMART EXPRESS"
                "load_type" => "NON-DOCUMENT",
                "description" => $orderData['product_name'],
                "dimension_unit" => "cm",
                "length" => $orderData['length'],
                "width" => $orderData['width'],
                "height" => $orderData['height'],
                "weight_unit" => "kg",
                "weight" => $orderData['weight'],
                "declared_value" => $orderData['total_price'],
                "num_pieces" => "1",
                "origin_details" => [
                    "name" => "ELITE WORLD WAREHOUSE",
                    "phone" => "9876543210", // Ensure this is your actual warehouse contact
                    "address_line_1" => "ELITE WORLD WAREHOUSE # 49 3rd floor galaxy mall JC nagar",
                    "address_line_2" => "near women's college",
                    "pincode" => "580020",
                    "city" => "Hubali",
                    "state" => "Karnataka"
                ],
                "destination_details" => [
                    "name" => $orderData['customer_name'],
                    "phone" => $orderData['customer_phone'],
                    "address_line_1" => $orderData['shipping_address'],
                    "pincode" => $orderData['shipping_pincode'],
                    "city" => $orderData['shipping_city'],
                    "state" => $orderData['shipping_state']
                ],
                "customer_reference_number" => $orderData['order_id'],
                "commodity_id" => "99",
                "is_risk_surcharge_applicable" => false,
                "invoice_number" => "INV-" . $orderData['order_id'],
                "invoice_date" => date("d M Y")
            ]
        ]
    ];

    $jsonPayload = json_encode($payload);

    // Initialize cURL
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "api-key: " . $apiKey
    ]);

    // Execute and handle response
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($error) {
        return ["status" => "error", "message" => "CURL Error: " . $error];
    }

    $result = json_decode($response, true);

    // Check if API call was successful and returned an AWB
    if ($httpCode == 200 && isset($result['data'][0]['success']) && $result['data'][0]['success'] == true) {
        return [
            "status" => "success",
            "awb_number" => $result['data'][0]['reference_number'],
            "raw_data" => $result
        ];
    } else {
        return [
            "status" => "failed",
            "message" => "API rejected request or returned an error",
            "details" => $result
        ];
    }
}

// --- Usage Example ---
$myOrder = [
    'order_id' => '10254',
    'product_name' => 'Men Cotton T-shirt',
    'customer_name' => 'John Doe',
    'customer_phone' => '9999999999',
    'shipping_address' => 'House No 12, MG Road',
    'shipping_pincode' => '560001',
    'shipping_city' => 'Bengaluru',
    'shipping_state' => 'Karnataka',
    'weight' => '0.5',
    'length' => '10', 
    'width' => '10', 
    'height' => '5',
    'total_price' => '499.00'
];

$sync = syncOrderWithDTDC($myOrder);

if ($sync['status'] == 'success') {
    echo "Order Synced Successfully! <br>";
    echo "AWB Number (Tracking): " . $sync['awb_number'];
} else {
    echo "Sync Failed. <br>";
    echo "Error Details: <pre>" . print_r($sync['details'], true) . "</pre>";
}