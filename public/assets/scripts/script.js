$(document).ready(function() {

    $('#contactForm').on('submit', function(e){
        e.preventDefault();
        $.ajax({
            url: "sample_form_submit",
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                console.log(response.message);
            }
        });
    });

});