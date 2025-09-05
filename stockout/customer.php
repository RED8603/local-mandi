<?php
require_once '../include/database.php';

// Query to fetch all customer data
$query = "SELECT * FROM sale_party WHERE status='PURCHASE' GROUP BY cus_id";
$result = mysqli_query($con, $query);

$customerData = [];
while ($row = mysqli_fetch_assoc($result)) {
    $customerData[] = [
        'cus_id' => $row['cus_id'],
        'cus_name' => $row['cus_name'],
        'cus_uname' => $row['cus_uname']
    ];
}

// Return JSON-encoded data
echo json_encode($customerData);
?>