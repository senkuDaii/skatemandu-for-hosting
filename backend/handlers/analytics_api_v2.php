<?php
// backend/handlers/analytics_api_v2.php
// Alternative analytics API endpoint

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=skatemandu;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $type = $_GET['type'] ?? 'overview';
    
    switch ($type) {
        case 'overview':
            $totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
            $totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
            
            // Sum of successful payments
            $stmt = $pdo->query("SELECT COALESCE(SUM(amount_npr),0) FROM payments WHERE status = 'success'");
            $totalRevenue = (int)$stmt->fetchColumn();
            
            // Recent orders with user email
            $recentStmt = $pdo->query("SELECT o.id, o.total_amount_npr, o.status, o.created_at, u.email
                                       FROM orders o
                                       LEFT JOIN users u ON u.id = o.user_id
                                       ORDER BY o.created_at DESC
                                       LIMIT 10");
            $recentOrders = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'stats' => [
                    'totalOrders' => $totalOrders,
                    'totalUsers' => $totalUsers,
                    'totalProducts' => $totalProducts,
                    'totalRevenue' => $totalRevenue
                ],
                'recentOrders' => $recentOrders
            ]);
            break;
            
        case 'sales_chart':
            // Revenue per day for last 7 days, based on orders table
            $stmt = $pdo->prepare("SELECT DATE(created_at) AS date, SUM(total_amount_npr) AS total
                                   FROM orders
                                   WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                                     AND status <> 'cancelled'
                                   GROUP BY DATE(created_at)
                                   ORDER BY DATE(created_at)");
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;

        case 'payment_methods':
            // Count of orders by payment method
            $stmt = $pdo->prepare("SELECT payment_method, COUNT(*) AS count
                                   FROM orders
                                   GROUP BY payment_method");
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;

        case 'top_products':
            // Top products by quantity sold
            $stmt = $pdo->prepare("SELECT p.name, SUM(oi.quantity) AS qty
                                   FROM order_items oi
                                   JOIN products p ON p.id = oi.product_id
                                   JOIN orders o ON o.id = oi.order_id
                                   WHERE o.status <> 'cancelled'
                                   GROUP BY oi.product_id
                                   ORDER BY qty DESC
                                   LIMIT 5");
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;

        default:
            echo json_encode(['error' => 'Unknown type']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
