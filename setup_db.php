<?php
// setup_db.php - Script to create new tables for suppliers, installments, and modify add_product

$conn = new mysqli('localhost', 'root', '', 'starbucks_pos', 3306);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create suppliers table
$sql1 = "CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    contact VARCHAR(255),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql1) === TRUE) {
    echo "Suppliers table created successfully.\n";
} else {
    echo "Error creating suppliers table: " . $conn->error . "\n";
}

// Create installments table
$sql2 = "CREATE TABLE IF NOT EXISTS installments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('pending', 'paid', 'overdue') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql2) === TRUE) {
    echo "Installments table created successfully.\n";
} else {
    echo "Error creating installments table: " . $conn->error . "\n";
}

// Add supplier_id to add_product table if not exists
$result = $conn->query("SHOW COLUMNS FROM add_product LIKE 'supplier_id'");
if ($result->num_rows == 0) {
    $sql3 = "ALTER TABLE add_product ADD COLUMN supplier_id INT NULL";
    if ($conn->query($sql3) === TRUE) {
        echo "supplier_id column added to add_product table successfully.\n";
    } else {
        echo "Error adding supplier_id column: " . $conn->error . "\n";
    }
} else {
    echo "supplier_id column already exists in add_product table.\n";
}

// Create sales table
$sql4 = "CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cashier_id INT NOT NULL,
    customer_name VARCHAR(255),
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'installment', 'gcash') DEFAULT 'cash',
    reference_number VARCHAR(255) NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create sales_items table
$sql4_1 = "CREATE TABLE IF NOT EXISTS sales_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id),
    FOREIGN KEY (product_id) REFERENCES add_product(id)
)";
if ($conn->query($sql4) === TRUE) {
    echo "Sales table created successfully.\n";
} else {
    echo "Error creating sales table: " . $conn->error . "\n";
}

if ($conn->query($sql4_1) === TRUE) {
    echo "Sales_items table created successfully.\n";
} else {
    echo "Error creating sales_items table: " . $conn->error . "\n";
}

// Add reference_number column if not exists
$result = $conn->query("SHOW COLUMNS FROM sales LIKE 'reference_number'");
if ($result->num_rows == 0) {
    $sql5 = "ALTER TABLE sales ADD COLUMN reference_number VARCHAR(255) NULL";
    if ($conn->query($sql5) === TRUE) {
        echo "reference_number column added to sales table successfully.\n";
    } else {
        echo "Error adding reference_number column: " . $conn->error . "\n";
    }
} else {
    echo "reference_number column already exists in sales table.\n";
}

// Update payment_method enum to include 'gcash' if not already included
$result = $conn->query("SHOW COLUMNS FROM sales LIKE 'payment_method'");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (strpos($row['Type'], 'gcash') === false) {
        $sql6 = "ALTER TABLE sales MODIFY COLUMN payment_method ENUM('cash', 'card', 'installment', 'gcash') DEFAULT 'cash'";
        if ($conn->query($sql6) === TRUE) {
            echo "payment_method enum updated to include 'gcash'.\n";
        } else {
            echo "Error updating payment_method enum: " . $conn->error . "\n";
        }
    } else {
        echo "payment_method enum already includes 'gcash'.\n";
    }
}

// Create restock_logs table
$sql7 = "CREATE TABLE IF NOT EXISTS restock_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    previous_stock INT NOT NULL,
    added_stock INT NOT NULL,
    new_stock INT NOT NULL,
    restocked_by INT NOT NULL,
    restocked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES add_product(id),
    FOREIGN KEY (restocked_by) REFERENCES users(id)
)";
if ($conn->query($sql7) === TRUE) {
    echo "Restock_logs table created successfully.\n";
} else {
    echo "Error creating restock_logs table: " . $conn->error . "\n";
}

$conn->close();
?>
