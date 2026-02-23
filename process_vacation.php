<?php
// Connect to database (Replace with your connection file)
include 'db_connection.php';

// Fetch user ID (Assuming user authentication exists)
$user_id = 1;  // Replace this with dynamic session-based user ID

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Calculate the number of vacation days
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    $vacation_days = $interval->days + 1;

    // Fetch the current subscription end date
    $query = "SELECT end_date FROM subscriptions WHERE user_id = $user_id ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $current_end_date = new DateTime($row['end_date']);

    // Add vacation days to the end date
    $new_end_date = $current_end_date->modify("+$vacation_days days")->format('Y-m-d');

    // Update the subscription table with the new end date
    $update_query = "UPDATE subscriptions SET end_date = '$new_end_date' WHERE user_id = $user_id";
    mysqli_query($conn, $update_query);

    // Store vacation details in a separate table
    $insert_vacation_query = "INSERT INTO vacation_history (user_id, start_date, end_date, created_at) 
                              VALUES ($user_id, '$start_date', '$end_date', NOW())";
    mysqli_query($conn, $insert_vacation_query);

    // Redirect back to current plan page
    header("Location: current-plan.php");
    exit();
}
?>
