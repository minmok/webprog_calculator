<?php
require_once 'db_connect.php'; 

$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0; 
$record = null;
$message = '';

if (isset($_POST['update_record'])) {
    $name = $_POST['customer_name'];
    $email = $_POST['customer_email'];
    $initial_amount = floatval($_POST['purchase_amount']);
    $bonus_option = $_POST['bonus_option'];
    
    // Recalculate Final Amount based on new inputs
    $final_amount = $initial_amount;
    switch ($bonus_option) {
        case 'bonus1': 
            $final_amount = $initial_amount * 0.95; // 5% Discount
            break;
        case 'bonus2': 
            $final_amount = $initial_amount - 10.00; // RM10 Off
            break;
        case 'bonus3': 
            // No Bonus
            break;
    }

    // Execute the UPDATE query to change data in the database
    $stmt = $conn->prepare("UPDATE sales_records SET customer_name=?, customer_email=?, purchase_amount=?, bonus_option=?, final_amount=? WHERE id=?");
    $stmt->bind_param("ssdsdi", $name, $email, $initial_amount, $bonus_option, $final_amount, $id);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        // Redirect back to the result page to show the UPDATED data
        header("Location: calculate.php?id=" . $id);
        exit();
    } else {
        $message = "Error updating record: " . $stmt->error;
        $stmt->close();
    }
}

if ($id > 0) {
    // Fetch the existing record from the database
    $sql = "SELECT * FROM sales_records WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($record = $result->fetch_assoc()) {
        // Data successfully loaded into $record array for display
    } else {
        die("Record not found for editing.");
    }
    $stmt->close();
} else {
    die("Invalid record ID. Cannot edit.");
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Sales Detail</title>
    <meta charset="UTF-8">
    <title>Edit Sales Detail</title>
    <style>

        input, 
        select, 
        button {
            color: black !important;
        }
    </style>
</head>
<body>
    <h1 style="background-color: #5bc0de; color: white; padding: 10px; text-align: center;">
        Edit Sales Record (ID: <?php echo $id; ?>)
    </h1>
    
    <div style="border: 1px solid #ccc; padding: 20px; width: 400px; margin: 20px auto; background-color: #f7f7f7;">
        <?php if ($message) echo "<p style='color: red;'>$message</p>"; ?>

        <form action="edit.php?id=<?php echo $id; ?>" method="POST">
            
            <label for="name">Customer Name:</label><br>
            <input type="text" id="name" name="customer_name" value="<?php echo htmlspecialchars($record['customer_name']); ?>" required style="width: 100%; padding: 5px; color: black;"><br><br>

            <label for="email">Customer Email:</label><br>
            <input type="email" id="email" name="customer_email" value="<?php echo htmlspecialchars($record['customer_email']); ?>" required style="width: 100%; padding: 5px; color: black;"><br><br>

            <label for="amount">Purchase Amount (in RM):</label><br>
            <input type="number" step="0.01" id="amount" name="purchase_amount" value="<?php echo htmlspecialchars($record['purchase_amount']); ?>" required style="width: 100%; padding: 5px; color: black;"><br><br>

            <label for="bonus">Select a Bonus Option:</label>
            <select id="bonus" name="bonus_option" required style="padding: 5px;">
                <option value="bonus1" <?php if ($record['bonus_option'] == 'bonus1') echo 'selected'; ?>>Bonus 1</option>
                <option value="bonus2" <?php if ($record['bonus_option'] == 'bonus2') echo 'selected'; ?>>Bonus 2</option>
                <option value="bonus3" <?php if ($record['bonus_option'] == 'bonus3') echo 'selected'; ?>>Bonus 3</option>
            </select><br><br>

            <button type="submit" name="update_record" style="padding: 10px 20px;">Update</button>
            <button type="button" onclick="window.location.href='calculate.php?id=<?php echo $id; ?>'">Cancel</button>
        </form>
    </div>
</body>
</html>