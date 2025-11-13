<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db_connect.php'; 

// Initialize variables
$name = $email = $bonus_option = $bonus_description = '';
$initial_amount = $final_amount = 0.00;
$last_id = null; // Used to hold the record ID

if (isset($_POST['calculate'])) {
    $name = $_POST['customer_name'];
    $email = $_POST['customer_email'];
    $initial_amount = floatval($_POST['purchase_amount']);
    $bonus_option = $_POST['bonus_option'];
    
    // Perform Calculation
    switch ($bonus_option) {
        case 'bonus1':
            $final_amount = $initial_amount * 0.95;
            $bonus_description = '5% Discount Applied';
            break;
        case 'bonus2':
            $final_amount = $initial_amount - 10.00;
            $bonus_description = 'RM10 Off Applied';
            break;
        case 'bonus3':
            $final_amount = $initial_amount;
            $bonus_description = 'No Bonus Applied';
            break;
    }

    // Insert Data into Database
    $stmt = $conn->prepare("INSERT INTO sales_records (customer_name, customer_email, purchase_amount, bonus_option, final_amount) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("MySQL Prepare Error (INSERT): " . $conn->error);
    }
    
    $stmt->bind_param("ssdsd", $name, $email, $initial_amount, $bonus_option, $final_amount);
    
    if ($stmt->execute()) {
        $last_id = $conn->insert_id; // Get ID of the new record
    } else {
        die("SQL Execute Failed (INSERT): " . $stmt->error);
    }
    $stmt->close();
    
} else if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Fetch the single record from the database
    $sql = "SELECT * FROM sales_records WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("MySQL Prepare Error (SELECT): " . $conn->error);
    }
    
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Assign fetched data to variables for display
        $name = $row['customer_name'];
        $email = $row['customer_email'];
        $initial_amount = $row['purchase_amount'];
        $bonus_option = $row['bonus_option'];
        $final_amount = $row['final_amount'];
        $last_id = $id;

        // Determine bonus description for display
        switch ($bonus_option) {
            case 'bonus1': $bonus_description = '5% Discount Applied'; break;
            case 'bonus2': $bonus_description = 'RM10 Off Applied'; break;
            case 'bonus3': $bonus_description = 'No Bonus Applied'; break;
        }
    } else {
        die("Record not found for display.");
    }
    $stmt->close();

} else {
    // Neither POST nor GET with ID was provided
    die("Error: Invalid request. Please start from the input form."); 
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Calculation Result</title>
</head>
<body>
    <div style="text-align: center; font-family: Arial, sans-serif;">
        <h1 style="background-color: #5bc0de; color: white; padding: 10px; text-align: center;">Calculation Result</h1>
        <h2>Result</h2>
        
        <p>Customer Name: <strong><?php echo htmlspecialchars($name); ?></strong></p>
        <p>Customer Email: <strong><?php echo htmlspecialchars($email); ?></strong></p>
        <p>Initial Purchase Amount: <strong>RM <?php echo number_format($initial_amount, 2); ?></strong></p>
        <p>Bonus Option: <strong><?php echo htmlspecialchars($bonus_option) . ' - ' . htmlspecialchars($bonus_description); ?></strong></p>
        <p style="font-size: 1.5em; margin-top: 20px;">Final Amount: <strong>RM <?php echo number_format($final_amount, 2); ?></strong></p>

        <hr style="width: 50%;">

        <form method="GET" action="edit.php" style="display:inline; margin-right: 10px;">
            <input type="hidden" name="id" value="<?php echo $last_id; ?>">
            <button type="submit" style="color: black !important;">Edit</button>
        </form>
        
        <button onclick="window.location.href='index.html'" style="color: black !important;">Back</button>

    </div>
</body>
</html>