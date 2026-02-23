<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/subscription.css">
</head>
<body>
    <!-- Navigation Bar -->
    <?php include 'header.html'; ?>

    <div class="container">
        <section id="subscription-options">
            <h2>Select Your Subscription</h2>
            <div class="subscription-options">
                <div class="option-card">
                    <h3>Monthly</h3>
                    <p>Access all services for 30 days.</p>
                    <p><strong>Price:</strong> Rs. 500.00</p>
                    <button class="action-btn" onclick="redirectToForm('monthly_form.php')">Choose Monthly</button>
                </div>

                <div class="option-card">
                    <h3>Quarterly</h3>
                    <p>Access all services for 90 days.</p>
                    <p><strong>Price:</strong> Rs. 1400.00</p>
                    <button class="action-btn" onclick="redirectToForm('quarterly_form.php')">Choose Quarterly</button>

                </div>
                <div class="option-card">
                    <h3>Yearly</h3>
                    <p>Access all services for 365 days.</p>
                    <p><strong>Price:</strong> Rs. 5000.00</p>
                    <button class="action-btn" onclick="redirectToForm('yearly_form.php')">Choose Yearly</button>
                </div>
            </div>
            <div class="view-buttons">
                <button class="action-btn" onclick="toggleSubscriptionDetails()">View Current Subscription</button>
                <button class="action-btn" onclick="toggleVacationHistory()">View Vacation History</button>
            </div>
        </section>
        <script>
    function redirectToForm(formUrl) {
        window.location.href = formUrl;
    }
</script>
        <section id="subscriptions">
            <h2>Your Subscriptions</h2>

            <table class="subscriptions-table">
                <thead>
                    <tr>
                       
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Total Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                 
                        <td>Monthly</td>
                        <td>2024-12-01</td>
                        <td>2025-01-01</td>
                        <td>Active</td>
                        <td>Rs. 500.00</td>
                        <td>
                            <button class="action-btn" onclick="toggleSubscriptionDetails()">View Details</button>
                            <button class="action-btn" onclick="toggleVacationHistory()">Vacation History</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Subscription Details Section -->
            <div class="subscription-details-container hidden" id="subscriptionDetails">
                <h3>Subscription Details</h3>
                <table class="subscription-details-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Monthly</td>
                            <td>Access to all services for one month</td>
                            <td>Rs. 500.00</td>
                            <td>2024-11-01</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Vacation History Section -->
            <div class="vacation-history-container hidden" id="vacationHistory">
                <h3>Vacation History</h3>
                <table class="vacation-history-table">
                    <thead>
                        <tr>
                            <th>Vacation ID</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>401</td>
                            <td>2024-12-10</td>
                            <td>2024-12-20</td>
                            <td>2024-12-01</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>


   <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>

    <script>
        function toggleSubscriptionDetails() {
            const subscriptionDetails = document.getElementById('subscriptionDetails');
            subscriptionDetails.classList.toggle('hidden');

            const vacationHistory = document.getElementById('vacationHistory');
            if (!vacationHistory.classList.contains('hidden')) {
                vacationHistory.classList.add('hidden');
            }
        }

        function toggleVacationHistory() {
            const vacationHistory = document.getElementById('vacationHistory');
            vacationHistory.classList.toggle('hidden');

            const subscriptionDetails = document.getElementById('subscriptionDetails');
            if (!subscriptionDetails.classList.contains('hidden')) {
                subscriptionDetails.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
