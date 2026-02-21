<?php
require_once 'config/config.php';

try {
    // Check if categories exist
    $stmt = $pdo->query("SELECT id FROM add_categories LIMIT 1");
    $category = $stmt->fetch();
    if (!$category) {
        // Add a sample category
        $pdo->exec("INSERT INTO add_categories (name) VALUES ('Beverages')");
        $category_id = $pdo->lastInsertId();
    } else {
        $category_id = $category['id'];
    }

    // Add sample product
    $stmt = $pdo->prepare("INSERT INTO add_product (product_name, price, stock, category_id) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Sample Coffee', 150.00, 10, $category_id]);
    echo "Sample product added successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
