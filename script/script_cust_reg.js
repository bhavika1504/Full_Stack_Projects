$(document).ready(function () {
    $('#registrationForm').submit(function (e) {
        const fname = $('#first_name').val();
        if (/^\d+$/.test(fname)) { 
            alert('Please enter a valid first name');
            e.preventDefault();
        }

        const lname = $('#last_name').val();
        if (/^\d+$/.test(lname)) { 
            alert('Please enter a valid last name');
            e.preventDefault();
        }

        if (!$('#city').val()) {
            alert('Please select a city.');
            e.preventDefault();
        }

        if (!$('#state').val()) {
            alert('Please select a city to get state.');
            e.preventDefault();
        }

        if (!$('#country').val()) {
            alert('Please select a city to get country.');
            e.preventDefault();
        }
    });
});
