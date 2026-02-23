<?php
include 'db_connection.php';

if (isset($_POST['country_id']) && !empty($_POST['country_id'])) {
    $country_id = intval($_POST['country_id']);
    $sql_state = "SELECT state_id, state_name FROM state_table WHERE country_id = $country_id";
    $result_state = $conn->query($sql_state);

    if ($result_state && $result_state->num_rows > 0) {
        echo '<option value="">Select State</option>';
        while ($row = $result_state->fetch_assoc()) {
            echo "<option value='" . $row['state_id'] . "'>" . $row['state_name'] . "</option>";
        }
    } else {
        echo '<option value="">No states available</option>';
    }
} else {
    echo '<option value="">No states available</option>';
}
?>
