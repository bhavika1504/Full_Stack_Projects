document.getElementById("view-table-btn").addEventListener("click", function () {
    document.getElementById("menu-table-container").style.display = "block";
    document.getElementById("add-item-form").style.display = "none";
});

document.getElementById("add-item-btn").addEventListener("click", function () {
    document.getElementById("menu-table-container").style.display = "none";
    document.getElementById("add-item-form").style.display = "flex";
});
