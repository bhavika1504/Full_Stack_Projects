<?php
include 'db_connection.php';

if (isset($_POST['state_id']) && !empty($_POST['state_id'])) {
    $state_id = intval($_POST['state_id']);
    $sql_city = "SELECT city_id, city_name FROM city_table WHERE state_id = $state_id";
    $result_city = $conn->query($sql_city);

    if ($result_city && $result_city->num_rows > 0) {
        echo '<option value="">Select City</option>';
        while ($row = $result_city->fetch_assoc()) {
            echo "<option value='" . $row['city_id'] . "'>" . $row['city_name'] . "</option>";
        }
    } else {
        echo '<option value="">No cities available</option>';
    }
} else {
    echo '<option value="">No cities available</option>';
}
?>
