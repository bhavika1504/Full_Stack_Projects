<?php
include_once "db_connection.php";

// Get the menu_id from the button click
$menu_id = isset($_GET['menu_id']) ? htmlspecialchars(strip_tags($_GET['menu_id'])) : '';


// Fetch the menu name from the database
$menu_name = '';
if (!empty($menu_id)) {
    $query = "SELECT menu_name FROM menu_mst WHERE menu_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $menu_id);
    $stmt->execute();
    $stmt->bind_result($menu_name);
    $stmt->fetch();
    $stmt->close();
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/add_menu_items.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <title>Add Menu Items</title>
</head>
<body class="bg-light">
<?php include_once "sidebar_sp.php"; ?>
    <div class="container bg-white p-4 mt-3 border border-1 rounded shadow">
        <div class="row">
        <h1 class="text-dark col-md-12">
    Add Menu Items For 
    <span class="text-danger fw-bold"><?php echo htmlspecialchars($menu_name); ?></span>
</h1>


            <button type="button" class="btn btn-pink col-md-2 ms-auto add-more-form"><i class="fa fa-plus"></i></button>
        </div>
        <div class="card-body">
            <form action="save_menu_items_sp.php" method="post">
                <input type="hidden" name="menu_id" value="<?php echo $menu_id; ?>">
                <div class="row m-auto main-form">
                    <div class="col-md-3 form-floating p-1">
                        <select class="form-control form-control-lg menu-item" name="menu_item[]" style="height: 80px;" required>
                            <option value="">Select a Menu Item</option>
                            <?php
                            $sql = "SELECT item_id, item_name FROM menu_items";
                            $result = $conn->query($sql);
                            while ($row = $result->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($row['item_id']) . '">' . htmlspecialchars($row['item_name']) . '</option>';
                            }
                            ?>
                        </select>
                        <label>Select Item</label>
                    </div>
                    <div class="col-md-3 form-floating p-1">
                        <input type="text" class="form-control price form-control-lg" style="height: 80px;" name="price[]" readonly>
                        <label>Price</label>
                    </div>
                    <div class="col-md-4 form-floating p-1">
                        <textarea class="form-control form-control-lg description" name="description[]" style="height: 80px;" readonly></textarea>
                        <label>Description</label>
                    </div>
                    <div class="col-md-2 p-1">
                        <button type="button" class="btn btn-danger remove-btn"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
                <div class="paste-new-forms"></div>
                <button type="submit" name="save_menu_items" class="btn btn-grey mt-3" onclick="windows.location.href('manage_menu.php')">Save Items</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
       $(document).ready(function () {
            // Handle menu item selection change
            $(document).on("change", ".menu-item", function () {
                var item_id = $(this).val();
                var parentRow = $(this).closest(".main-form");

                if (item_id) {
                    $.ajax({
                        url: "fetch_item_menu.php",
                        type: "GET",
                        data: { item_id: item_id },
                        dataType: "json",
                        success: function (response) {
                            if (response && typeof response === "object" && !response.error) {
                                parentRow.find(".price").val(response.price || "N/A");
                                parentRow.find(".description").val(response.description || "No description");
                            } else {
                                console.error("Invalid JSON response:", response);
                                alert("Error: Invalid item data received.");
                            }
                        },
                        error: function (xhr) {
                            console.error("AJAX Error:", xhr.status, xhr.statusText, xhr.responseText);
                            alert("Failed to fetch item details. Please check your connection.");
                        }
                    });
                } else {
                    parentRow.find(".price, .description").val("");
                }
            });

            // Add More Form Functionality
            $(document).on("click", ".add-more-form", function () {
                var newForm = $(".main-form:first").clone();

                // Reset values
                newForm.find("input, textarea, select").val("");
                newForm.find(".price, .description").val("");
                newForm.find(".menu-item").val("");

                $(".paste-new-forms").append(newForm);
            });

            // Remove Form Functionality
            $(document).on("click", ".remove-btn", function () {
                if ($(".main-form").length > 1) {
                    $(this).closest(".main-form").remove();
                } else {
                    alert("At least one menu item must be present.");
                }
            });
        });
    </script>
</body>
</html>
