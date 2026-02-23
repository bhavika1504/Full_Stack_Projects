// Initialize the cart if it doesn't exist
if (!localStorage.getItem("cart")) {
    localStorage.setItem("cart", JSON.stringify([]));
}

// Get cart data from localStorage
const cart = JSON.parse(localStorage.getItem("cart"));

// Function to update the cart UI
function updateCart() {
    const cartItemsContainer = document.getElementById("cart-items");
    const totalPriceElement = document.getElementById("total-price");

    // Clear existing items
    cartItemsContainer.innerHTML = "";

    let totalPrice = 0;

    // Add items to cart table
    cart.forEach((item, index) => {
        const row = document.createElement("tr");

        const itemName = document.createElement("td");
        itemName.textContent = item.name;

        const itemPrice = document.createElement("td");
        itemPrice.textContent = "₹" + item.price;

        const removeButton = document.createElement("button");
        removeButton.textContent = "Remove";
        removeButton.addEventListener("click", () => removeItem(index));

        const actionCell = document.createElement("td");
        actionCell.appendChild(removeButton);

        row.appendChild(itemName);
        row.appendChild(itemPrice);
        row.appendChild(actionCell);

        cartItemsContainer.appendChild(row);

        totalPrice += item.price;
    });

    // Update total price
    totalPriceElement.textContent = totalPrice;
}

// Function to remove an item from the cart
function removeItem(index) {
    const cart = JSON.parse(localStorage.getItem("cart"));
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCart();
}

// Initialize the cart display
updateCart();
