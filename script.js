
$(document).ready(function() {

    $("#regForm").submit(function(e) {

        var name = $("#name").val();
        var phone = $("#phone").val();

        if (name.trim() == "") {
            alert("Please enter your name");
            e.preventDefault();
        }
        else if (!/^\d{10}$/.test(phone)) {
            alert("Please enter a valid 10 digit phone number");
            e.preventDefault();
        }
        else {
            alert("Registration form submitted successfully!");
        }

    });

});
