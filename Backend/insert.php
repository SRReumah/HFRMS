<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hf_rms");

if ($conn->connect_error) {
    die("<script>alert('Connection failed: " . $conn->connect_error . "'); window.history.back();</script>");
}

function redirect($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.location.href='../frontend/index.html';</script>";
    exit();
}

// ========== ADD CUSTOMER ==========
if (isset($_POST['customer_name']) && !isset($_POST['order_id'])) {
    $customer_id = !empty($_POST['customer_id']) ? $_POST['customer_id'] : null;
    $name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    
    if (empty($name) || empty($phone)) {
        redirect("Name and Phone are required!");
    }
    
    // Auto-generate ID if empty
    if (empty($customer_id)) {
        $result = $conn->query("SELECT MAX(CAST(SUBSTRING(customer_id, 2) AS UNSIGNED)) as max_id FROM customer");
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        $customer_id = "C" . str_pad($next_id, 3, "0", STR_PAD_LEFT);
    }
    
    // Check if ID exists
    $check = $conn->prepare("SELECT customer_id FROM customer WHERE customer_id = ?");
    $check->bind_param("s", $customer_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        redirect("Customer ID '$customer_id' already exists!");
    }
    $check->close();
    
    // Insert
    $stmt = $conn->prepare("INSERT INTO customer (customer_id, customer_name, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $customer_id, $name, $phone);
    
    if ($stmt->execute()) {
        redirect("✓ Customer '$name' added! ID: $customer_id");
    } else {
        redirect("Error: " . $stmt->error);
    }
    $stmt->close();
}

// ========== ADD STAFF ==========
elseif (isset($_POST['staff_name'])) {
    $staff_id = !empty($_POST['staff_id']) ? $_POST['staff_id'] : null;
    $name = $_POST['staff_name'];
    $role = $_POST['role'];
    
    if (empty($name) || empty($role)) {
        redirect("Name and Role are required!");
    }
    
    if (empty($staff_id)) {
        $result = $conn->query("SELECT MAX(CAST(SUBSTRING(staff_id, 2) AS UNSIGNED)) as max_id FROM staff");
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        $staff_id = "S" . str_pad($next_id, 3, "0", STR_PAD_LEFT);
    }
    
    $check = $conn->prepare("SELECT staff_id FROM staff WHERE staff_id = ?");
    $check->bind_param("s", $staff_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        redirect("Staff ID '$staff_id' already exists!");
    }
    $check->close();
    
    $stmt = $conn->prepare("INSERT INTO staff (staff_id, staff_name, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $staff_id, $name, $role);
    
    if ($stmt->execute()) {
        redirect("✓ Staff '$name' added! Role: $role");
    } else {
        redirect("Error: " . $stmt->error);
    }
    $stmt->close();
}

// ========== ADD MENU ITEM ==========
elseif (isset($_POST['item_name'])) {
    $menu_id = !empty($_POST['menu_id']) ? $_POST['menu_id'] : null;
    $item_name = $_POST['item_name'];
    $price = floatval($_POST['price']);
    
    if (empty($item_name) || $price <= 0) {
        redirect("Item name and valid price required!");
    }
    
    if (empty($menu_id)) {
        $result = $conn->query("SELECT MAX(CAST(SUBSTRING(menu_id, 2) AS UNSIGNED)) as max_id FROM menu");
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        $menu_id = "M" . str_pad($next_id, 3, "0", STR_PAD_LEFT);
    }
    
    $check = $conn->prepare("SELECT menu_id FROM menu WHERE menu_id = ?");
    $check->bind_param("s", $menu_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        redirect("Menu ID '$menu_id' already exists!");
    }
    $check->close();
    
    $stmt = $conn->prepare("INSERT INTO menu (menu_id, item_name, price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $menu_id, $item_name, $price);
    
    if ($stmt->execute()) {
        redirect("✓ '$item_name' added! Price: ₹" . number_format($price, 2));
    } else {
        redirect("Error: " . $stmt->error);
    }
    $stmt->close();
}

// ========== CREATE ORDER ==========
elseif (isset($_POST['order_id']) && isset($_POST['customer_id'])) {
    $order_id = $_POST['order_id'];
    $customer_id = $_POST['customer_id'];
    $staff_id = $_POST['staff_id'];
    $order_date = $_POST['order_date'];
    
    if (empty($order_id) || empty($customer_id) || empty($staff_id) || empty($order_date)) {
        redirect("All fields required!");
    }
    
    // Check if order exists
    $check = $conn->prepare("SELECT order_id FROM orders WHERE order_id = ?");
    $check->bind_param("s", $order_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        redirect("Order ID '$order_id' already exists!");
    }
    $check->close();
    
    // Check customer exists
    $check_cust = $conn->prepare("SELECT customer_id FROM customer WHERE customer_id = ?");
    $check_cust->bind_param("s", $customer_id);
    $check_cust->execute();
    $check_cust->store_result();
    
    if ($check_cust->num_rows == 0) {
        redirect("Customer ID '$customer_id' not found!");
    }
    $check_cust->close();
    
    // Check staff exists
    $check_staff = $conn->prepare("SELECT staff_id FROM staff WHERE staff_id = ?");
    $check_staff->bind_param("s", $staff_id);
    $check_staff->execute();
    $check_staff->store_result();
    
    if ($check_staff->num_rows == 0) {
        redirect("Staff ID '$staff_id' not found!");
    }
    $check_staff->close();
    
    $stmt = $conn->prepare("INSERT INTO orders (order_id, customer_id, staff_id, order_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $order_id, $customer_id, $staff_id, $order_date);
    
    if ($stmt->execute()) {
        redirect("✓ Order '$order_id' created!");
    } else {
        redirect("Error: " . $stmt->error);
    }
    $stmt->close();
}

// ========== ADD PAYMENT ==========
elseif (isset($_POST['payment_id']) && isset($_POST['order_id'])) {
    $payment_id = !empty($_POST['payment_id']) ? $_POST['payment_id'] : null;
    $order_id = $_POST['order_id'];
    $amount = floatval($_POST['amount']);
    $mode = $_POST['payment_mode'];
    
    if (empty($order_id) || $amount <= 0 || empty($mode)) {
        redirect("Order ID, amount, and payment mode required!");
    }
    
    if (empty($payment_id)) {
        $result = $conn->query("SELECT MAX(CAST(SUBSTRING(payment_id, 4) AS UNSIGNED)) as max_id FROM payment");
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        $payment_id = "PAY" . str_pad($next_id, 3, "0", STR_PAD_LEFT);
    }
    
    // Check if order exists
    $check = $conn->prepare("SELECT order_id FROM orders WHERE order_id = ?");
    $check->bind_param("s", $order_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows == 0) {
        redirect("Order ID '$order_id' not found!");
    }
    $check->close();
    
    $stmt = $conn->prepare("INSERT INTO payment (payment_id, order_id, amount, payment_mode) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $payment_id, $order_id, $amount, $mode);
    
    if ($stmt->execute()) {
        redirect("✓ Payment of ₹" . number_format($amount, 2) . " recorded!");
    } else {
        redirect("Error: " . $stmt->error);
    }
    $stmt->close();
}

else {
    redirect("Invalid request!");
}

$conn->close();
?>