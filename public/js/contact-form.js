// JavaScript Document
$(document).ready(function() {

    "use strict";

    $(".contact-form").submit(function(e) {
        var $form = $(this);
        var name = $form.find(".name");
        var email = $form.find(".email");
        var msg = $form.find(".message");
        var isValid = true;

        if (name.val() === "") {
            name.addClass("input-error");
            if (isValid) name.focus();
            isValid = false;
        } else {
            name.removeClass("input-error");
        }

        if (email.val() === "") {
            email.addClass("input-error");
            if (isValid) email.focus();
            isValid = false;
        } else {
            email.removeClass("input-error");
        }

        if (msg.val() === "") {
            msg.addClass("input-error");
            if (isValid) msg.focus();
            isValid = false;
        } else {
            msg.removeClass("input-error");
        }

        if (!isValid) {
            e.preventDefault();
            return false;
        }

        $form.find(".loading").fadeIn("slow").html("Sending...");
    });

    $("#reset").on("click", function() {
        $(".form-control").removeClass("input-error");
    });

});
