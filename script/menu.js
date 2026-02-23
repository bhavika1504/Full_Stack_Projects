// Initialize cart in localStorage if not present
if (!localStorage.getItem("cart")) {
    localStorage.setItem("cart", JSON.stringify([]));
}

// Handle Add to Cart button click
document.querySelectorAll(".add-to-cart").forEach(button => {
    button.addEventListener("click", () => {
        const item = button.getAttribute("data-item");
        const price = parseInt(button.getAttribute("data-price"));

        // Get the cart from localStorage
        const cart = JSON.parse(localStorage.getItem("cart"));

        // Add the new item to the cart
        cart.push({ item: item, price: price });

        // Save the updated cart back to localStorage
        localStorage.setItem("cart", JSON.stringify(cart));

        // Optional: Show a success message or update cart icon
        alert(`${item} added to cart!`);
    });
});
