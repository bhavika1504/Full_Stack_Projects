$(document).ready(function () {
    $("#login-form").submit(function (e) {
        let isValid = true;

        const email = $("#email").val().trim();
        const password = $("#password").val().trim();
        const userType = $("#user_type").val();

        $(".error").text("");

        if (email === "") {
            $("#email").next(".error").text("Please enter your email.");
            isValid = false;
        } else if (!validateEmail(email)) {
            $("#email").next(".error").text("Please enter a valid email.");
            isValid = false;
        }

        if (password === "") {
            $("#password").next(".error").text("Please enter your password.");
            isValid = false;
        }

        if (!userType) {
            $("#user_type").next(".error").text("Please select a user type.");
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    function validateEmail(email) {
        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return emailPattern.test(email);
    }
});
function togglePassword(fieldId) {
    let field = document.getElementById(fieldId);
    let icon = document.getElementById(fieldId + "Icon");
    if (field.type === "password") {
        field.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        field.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}