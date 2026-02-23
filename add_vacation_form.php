<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vacation</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/add_vacation_form.css">
</head>
<body>

    <?php include 'header.html'; ?>

    <div class="container">
        <section id="add-vacation">
            <h1 class="heading1">Add Vacation</h1>
            <form id="vacationForm" action="process_vacation.php" method="POST">
                <label for="start_date">Vacation Start Date:</label>
                <input type="date" id="start_date" name="start_date" required>

                <label for="end_date">Vacation End Date:</label>
                <input type="date" id="end_date" name="end_date" required>

                <button type="submit" class="action-btn">Submit</button>
            </form>
        </section>
    </div>

    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>

    <script>
        // Dummy subscription dates (Replace with PHP dynamic values)
        var subscriptionStart = "2024-02-01"; // Example start date
        var subscriptionEnd = "2024-06-30"; // Example end date

        // Get input elements
        var startDateInput = document.getElementById("start_date");
        var endDateInput = document.getElementById("end_date");
        var vacationForm = document.getElementById("vacationForm");

        // Set date limits
        startDateInput.min = subscriptionStart;
        startDateInput.max = subscriptionEnd;
        endDateInput.min = subscriptionStart;
        endDateInput.max = subscriptionEnd;

        // Update end date limits when start date changes
        startDateInput.addEventListener("change", function() {
            endDateInput.min = startDateInput.value;
        });

        // Form validation before submission
        vacationForm.addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent default submission

            var startDate = new Date(startDateInput.value);
            var endDate = new Date(endDateInput.value);

            // Validation: Start date must be before end date
            if (startDate >= endDate) {
                alert("End date must be greater than start date!");
                return;
            }

            // Success alert and redirect
            alert("Vacation added successfully!");
            window.location.href = "current_plan.php"; // Redirect to current plan page
        });
    </script>

</body>
</html>
