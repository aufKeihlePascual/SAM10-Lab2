$(document).ready(function() {

    $('#contactForm').on('submit', function(e){
        e.preventDefault();
        $.ajax({
            url: "sample_form_submit",
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                console.log(response.message);
                $('#text-display').text(response.message);
            }
        });
    });

    $('#withdrawForm').on('submit', function(e){
        e.preventDefault();
        $.ajax({
            url: "withdraw_submit",
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                let result = $('#result');
                result.empty();

                if (response.status == "error") {
                    result.html(response.message);
                } else {
                    let billsDisplay = response.bills.map(b => "<p>" + b + "</p>").join("");
                    console.log(billsDisplay);
                    result.html("<div>" + billsDisplay +"</div>");
                }
            }
        });
    });

});