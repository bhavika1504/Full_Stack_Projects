$(document).ready(function () {
    // Add to cart alert
    $('.add-to-cart').click(function () {
        alert('Item added to cart!');
    });

    // Smooth scroll to sections
    $('.nav-link').click(function (e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: $($(this).attr('href')).offset().top - 70
        }, 800);
    });
});
