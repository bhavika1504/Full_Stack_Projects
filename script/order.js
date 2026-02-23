document.addEventListener("DOMContentLoaded", () => {
    const orders = [
        { order_id: 101, order_date: "2024-12-01", status: "Completed", total_price: 250.50 },
        { order_id: 102, order_date: "2024-12-03", status: "Pending", total_price: 500.00 },
    ];

    const orderItems = {
        101: [
            { item: "Thaali", quantity: 2, price: 200.00 },
            { item: "Idli", quantity: 1, price: 50.50 },
        ],
        102: [
            { item: "Dal and Rice", quantity: 3, price: 500.00 },
        ],
    };

    const payments = {
        101: [
            { payment_id: 1, transaction_id: "TXN12345", status: "Completed", amount: 250.50, date: "2024-12-01" },
        ],
        102: [
            { payment_id: 2, transaction_id: "TXN12346", status: "Pending", amount: 500.00, date: "2024-12-03" },
        ],
    };

    const orderList = document.getElementById("order-list");
    orders.forEach((order) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${order.order_id}</td>
            <td>${order.order_date}</td>
            <td>${order.status}</td>
            <td>₹${order.total_price.toFixed(2)}</td>
            <td>
                <button class="action-btn" onclick="viewOrderDetails(${order.order_id})">View Details</button>
                <button class="payment-btn" onclick="viewPaymentHistory(${order.order_id})">View Payment History</button>
            </td>
        `;
        orderList.appendChild(row);
    });

    window.viewOrderDetails = (orderId) => {
        const detailsContainer = document.getElementById("order-details");
        const orderItemsTable = document.getElementById("order-items");

        // Clear existing data
        orderItemsTable.innerHTML = "";

        // Populate Order Items
        orderItems[orderId].forEach((item) => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${item.item}</td>
                <td>${item.quantity}</td>
                <td>₹${item.price.toFixed(2)}</td>
            `;
            orderItemsTable.appendChild(row);
        });

        // Display Order Details Section
        detailsContainer.style.display = "block";
        detailsContainer.scrollIntoView({ behavior: "smooth" });
    };

    window.viewPaymentHistory = (orderId) => {
        const paymentContainer = document.getElementById("payment-history");
        const paymentTable = document.getElementById("payment-details");

        // Clear existing data
        paymentTable.innerHTML = "";

        // Populate Payment History
        payments[orderId].forEach((payment) => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${payment.payment_id}</td>
                <td>${payment.transaction_id}</td>
                <td>${payment.status}</td>
                <td>₹${payment.amount.toFixed(2)}</td>
                <td>${payment.date}</td>
            `;
            paymentTable.appendChild(row);
        });

        // Display Payment History Section
        paymentContainer.style.display = "block";
        paymentContainer.scrollIntoView({ behavior: "smooth" });
    };
});
