// JavaScript Document
$(document).ready(function() {

    "use strict";

    $(".hero-request-form").submit(function(e) {
        var $form = $(this);
        var name = $form.find(".name");
        var email = $form.find(".email");
        var phone = $form.find(".phone");
        var visa = $form.find(".visa");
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

        if (phone.length && phone.val() === "") {
            phone.addClass("input-error");
            if (isValid) phone.focus();
            isValid = false;
        } else {
            phone.removeClass("input-error");
        }

        if (visa.val() === "") {
            visa.addClass("input-error");
            if (isValid) visa.focus();
            isValid = false;
        } else {
            visa.removeClass("input-error");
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
