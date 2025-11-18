<?php
class Order {
    private $conn;
    private $table_name = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Generate unique order number
    private function generateOrderNumber() {
        return 'ORD-' . strtoupper(uniqid()) . '-' . date('Ymd');
    }

    // Create new order
    public function createOrder($user_id, $order_data, $cart_items) {
        try {
            $this->conn->begin_transaction();

            // Calculate totals
            $total_amount = 0;
            foreach ($cart_items as $item) {
                $total_amount += ($item['price'] * $item['quantity']);
            }

            // Apply shipping and tax calculations
            $shipping_amount = 0; // You can implement your shipping calculation logic
            $tax_amount = $total_amount * 0.18; // 18% tax
            $discount_amount = 0; // You can implement your discount logic
            $final_amount = $total_amount + $shipping_amount + $tax_amount - $discount_amount;

            // Insert order
            $order_sql = "INSERT INTO orders (
                user_id, order_number, full_name, email, phone, address, 
                city, state, pincode, payment_type, payment_method,
                total_amount, shipping_amount, tax_amount, discount_amount, 
                final_amount, notes
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($order_sql);
            $order_number = $this->generateOrderNumber();

            $stmt->bind_param("issssssssssddddds",
                $user_id,
                $order_number,
                $order_data['full_name'],
                $order_data['email'],
                $order_data['phone'],
                $order_data['address'],
                $order_data['city'],
                $order_data['state'],
                $order_data['pincode'],
                $order_data['payment_type'],
                $order_data['payment_method'],
                $total_amount,
                $shipping_amount,
                $tax_amount,
                $discount_amount,
                $final_amount,
                $order_data['notes'] ?? ''
            );

            $stmt->execute();
            $order_id = $this->conn->insert_id;

            // Insert order items
            foreach ($cart_items as $item) {
                $item_sql = "INSERT INTO order_items (
                    order_id, product_id, product_name, quantity, 
                    price, total_price
                ) VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $this->conn->prepare($item_sql);
                $item_total = $item['price'] * $item['quantity'];

                $stmt->bind_param("iisidi",
                    $order_id,
                    $item['id'],
                    $item['name'],
                    $item['quantity'],
                    $item['price'],
                    $item_total
                );

                $stmt->execute();

                // Update product stock
                $stock_sql = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt = $this->conn->prepare($stock_sql);
                $stmt->bind_param("ii", $item['quantity'], $item['id']);
                $stmt->execute();
            }

            // Insert shipping information
            $shipping_sql = "INSERT INTO shipping_info (
                order_id, full_name, email, phone, address,
                city, state, pincode
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($shipping_sql);
            $stmt->bind_param("isssssss",
                $order_id,
                $order_data['full_name'],
                $order_data['email'],
                $order_data['phone'],
                $order_data['address'],
                $order_data['city'],
                $order_data['state'],
                $order_data['pincode']
            );

            $stmt->execute();

            $this->conn->commit();
            return [
                'success' => true,
                'order_id' => $order_id,
                'order_number' => $order_number
            ];

        } catch (Exception $e) {
            $this->conn->rollback();
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    // Get order details
    public function getOrderDetails($order_id) {
        $sql = "SELECT o.*, s.tracking_number, s.shipping_status 
                FROM orders o 
                LEFT JOIN shipping_info s ON o.id = s.order_id 
                WHERE o.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    // Get order items
    public function getOrderItems($order_id) {
        $sql = "SELECT * FROM order_items WHERE order_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        
        return $items;
    }

    // Update order status
    public function updateOrderStatus($order_id, $status) {
        $sql = "UPDATE orders SET order_status = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $order_id);
        
        return $stmt->execute();
    }

    // Update payment status
    public function updatePaymentStatus($order_id, $status) {
        $sql = "UPDATE orders SET payment_status = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $order_id);
        
        return $stmt->execute();
    }

    // Update shipping status
    public function updateShippingStatus($order_id, $status, $tracking_number = null) {
        $sql = "UPDATE shipping_info SET shipping_status = ?, tracking_number = ? WHERE order_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $status, $tracking_number, $order_id);
        
        return $stmt->execute();
    }

    // Get user's orders
    public function getUserOrders($user_id) {
        $sql = "SELECT o.*, s.shipping_status, s.tracking_number 
                FROM orders o 
                LEFT JOIN shipping_info s ON o.id = s.order_id 
                WHERE o.user_id = ? 
                ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        return $orders;
    }
} 