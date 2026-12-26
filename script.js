$(document).ready(function () {
    // Smooth fade-in on load
    $(".card").hide().fadeIn(350);

    // Load saved theme
    if (localStorage.getItem("reg_theme") === "dark") {
        $("body").addClass("dark-mode");
        $("#themeToggle").text("Light Mode");
    }

    // Dark / Light mode toggle
    $("#themeToggle").on("click", function () {
        $("body").toggleClass("dark-mode");
        const isDark = $("body").hasClass("dark-mode");
        localStorage.setItem("reg_theme", isDark ? "dark" : "light");
        $(this).text(isDark ? "Light Mode" : "Dark Mode");
    });

    // Live character counter for Statement of Purpose
    $("#statement").on("input", function () {
        $("#charCount").text($(this).val().length + " / 300");
    });

    // Allow only digits in phone field
    $("#phone").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

    // Clear error highlight on input
    $("input, select, textarea").on("input change", function () {
        $(this).removeClass("input-error");
    });

    // Reset button handler
    $("#resetBtn").on("click", function () {
        $("#errorBox").slideUp(150);
        $(".input-error").removeClass("input-error");
        $("#charCount").text("0 / 300");
    });

    // jQuery Client-Side Form Validation
    $("#registrationForm").on("submit", function (e) {
        const errors = [];
        $(".input-error").removeClass("input-error");

        const fullname = $("#fullname").val().trim();
        const email = $("#email").val().trim();
        const phone = $("#phone").val().trim();
        const dob = $("#dob").val();
        const gender = $('input[name="gender"]:checked').val();
        const nationality = $("#nationality").val().trim();
        const course = $("#course").val();
        const qualification = $("#qualification").val().trim();
        const percentage = $("#percentage").val().trim();
        const college = $("#college").val().trim();
        const address = $("#address").val().trim();
        const agree = $("#agree").is(":checked");

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phonePattern = /^[0-9]{10}$/;

        if (fullname.length < 2) {
            errors.push("Please enter your full name (at least 2 characters).");
            $("#fullname").addClass("input-error");
        }
        if (!emailPattern.test(email)) {
            errors.push("Please enter a valid email address.");
            $("#email").addClass("input-error");
        }
        if (!phonePattern.test(phone)) {
            errors.push("Please enter a valid 10-digit mobile number.");
            $("#phone").addClass("input-error");
        }
        if (!dob) {
            errors.push("Please select your Date of Birth.");
            $("#dob").addClass("input-error");
        }
        if (!gender) {
            errors.push("Please select your Gender.");
        }
        if (!nationality) {
            errors.push("Please enter your Nationality.");
            $("#nationality").addClass("input-error");
        }
        if (!course) {
            errors.push("Please select a Program / Course.");
            $("#course").addClass("input-error");
        }
        if (!qualification) {
            errors.push("Please enter your Highest Qualification.");
            $("#qualification").addClass("input-error");
        }
        if (!percentage) {
            errors.push("Please enter your Percentage / CGPA.");
            $("#percentage").addClass("input-error");
        }
        if (!college) {
            errors.push("Please enter your Previous School / College.");
            $("#college").addClass("input-error");
        }
        if (address.length < 5) {
            errors.push("Please enter your Permanent Address.");
            $("#address").addClass("input-error");
        }
        if (!agree) {
            errors.push("You must agree to the declaration before submitting.");
        }

        if (errors.length > 0) {
            e.preventDefault();
            const listHtml = "<strong>Please fix the following errors:</strong><ul>" +
                errors.map(err => "<li>" + err + "</li>").join("") +
                "</ul>";
            $("#errorBox").html(listHtml).stop(true, true).slideDown(200);
            $("html, body").animate({ scrollTop: $("#errorBox").offset().top - 80 }, 300);
        } else {
            $("#errorBox").hide();
            $("#submitBtn").text("Submitting...").prop("disabled", true);
        }
    });
});
