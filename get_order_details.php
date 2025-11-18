<?php
session_start();
require_once 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

// Check if order ID is provided and valid
$order_number = isset($_GET['id']) ? $_GET['id'] : '';
if (!$order_number) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Order number is required']);
    exit();
}

try {
    // Fetch order details with improved query to get all customer information
    $order_sql = "SELECT o.*, 
                  u.username as customer_name, 
                  u.email as customer_email,
                  o.full_name as shipping_name,
                  o.email as shipping_email,
                  o.phone as shipping_phone,
                  o.address as shipping_address,
                  o.city as shipping_city,
                  o.state as shipping_state,
                  o.pincode as shipping_pincode,
                  o.total_amount as order_total,
                  o.shipping_amount as shipping_cost,
                  o.tax_amount as tax,
                  o.discount_amount as discount,
                  o.final_amount as final_total
                  FROM orders o
                  LEFT JOIN users u ON o.user_id = u.id
                  WHERE o.order_number = ?
                  LIMIT 1";
    $stmt = $conn->prepare($order_sql);
    if (!$stmt) {
        throw new Exception("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param("s", $order_number);
    if (!$stmt->execute()) {
        throw new Exception("Error executing query: " . $stmt->error);
    }
    
    $order_result = $stmt->get_result();
    if ($order_result->num_rows === 0) {
        throw new Exception("Order not found");
    }
    
    $order = $order_result->fetch_assoc();
    $stmt->close();

    // Fetch order items
    $items_sql = "SELECT oi.*, 
                  p.name as product_name,
                  p.price as product_price,
                  (oi.quantity * oi.price) as total_price
                  FROM order_items oi
                  LEFT JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = ?
                  ORDER BY oi.id ASC";
    $stmt = $conn->prepare($items_sql);
    if (!$stmt) {
        throw new Exception("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param("i", $order['id']);
    if (!$stmt->execute()) {
        throw new Exception("Error executing query: " . $stmt->error);
    }
    
    $items_result = $stmt->get_result();
    $items = [];
    
    if ($items_result->num_rows > 0) {
        while ($item = $items_result->fetch_assoc()) {
            $items[] = [
                'product_name' => $item['product_name'] ?? 'Unknown Product',
                'quantity' => (int)$item['quantity'],
                'price' => number_format($item['price'], 2),
                'total' => number_format($item['total_price'], 2)
            ];
        }
    }
    $stmt->close();

    // Format the complete address
    $complete_address = '';
    if (!empty($order['shipping_address'])) {
        $complete_address = $order['shipping_address'];
        if (!empty($order['shipping_city'])) {
            $complete_address .= ', ' . $order['shipping_city'];
        }
        if (!empty($order['shipping_state'])) {
            $complete_address .= ', ' . $order['shipping_state'];
        }
        if (!empty($order['shipping_pincode'])) {
            $complete_address .= ' - ' . $order['shipping_pincode'];
        }
    }

    // Calculate the final total amount
    $total_amount = 0;
    if (!empty($order['final_total'])) {
        $total_amount = $order['final_total'];
    } else if (!empty($order['order_total'])) {
        $total_amount = $order['order_total'];
        if (!empty($order['shipping_cost'])) {
            $total_amount += $order['shipping_cost'];
        }
        if (!empty($order['tax'])) {
            $total_amount += $order['tax'];
        }
        if (!empty($order['discount'])) {
            $total_amount -= $order['discount'];
        }
    }

    // Prepare response with improved data structure
    $response = [
        'order_id' => $order['id'],
        'order_date' => date('M d, Y H:i', strtotime($order['created_at'])),
        'customer_name' => !empty($order['customer_name']) ? $order['customer_name'] : 
                          (!empty($order['shipping_name']) ? $order['shipping_name'] : 'Guest Customer'),
        'email' => !empty($order['customer_email']) ? $order['customer_email'] : 
                  (!empty($order['shipping_email']) ? $order['shipping_email'] : ''),
        'phone' => !empty($order['shipping_phone']) ? $order['shipping_phone'] : '',
        'address' => $complete_address,
        'payment_method' => !empty($order['payment_method']) ? $order['payment_method'] : 'Not specified',
        'total_amount' => number_format($total_amount, 2),
        'shipping_cost' => !empty($order['shipping_cost']) ? number_format($order['shipping_cost'], 2) : '0.00',
        'tax' => !empty($order['tax']) ? number_format($order['tax'], 2) : '0.00',
        'discount' => !empty($order['discount']) ? number_format($order['discount'], 2) : '0.00',
        'items' => $items
    ];

    header('Content-Type: application/json');
    echo json_encode($response);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => $e->getMessage()]);
}
?> 