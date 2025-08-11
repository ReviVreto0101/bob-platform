document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".password-eye").forEach((eyeIcon) => {
        eyeIcon.addEventListener("click", function () {
            let input = document.getElementById(this.dataset.input);

            if (input.type === "password") {
                input.type = "text";
                this.src = "/assets/images/password-eye-on.png";
            } else {
                input.type = "password";
                this.src = "/assets/images/password-eye.png";
            }
        });
    });
});

$(document).ready(function () {
    var header = $(".header-mobile");
    var isMenuOpen = false;
    var hamburgerMenu = $("#hamburger-menu");
    var hamburgerLines = $("#hamburger-menu .line");
    var hamburgerLinesOther = $("#hamburger-menu .second-line");
    var nameBusiness = $(".name-business");
    var headerBottom = $(".header-open-bottom");
    var Navbarlogo = $("a.navbar-brand");
    var LanguageIcon = $(".dropdown.language-dropdown");
    // Function to handle the hamburger menu styles
    function updateHamburgerStyles() {
        if (isMenuOpen) {
            header.css("background-color", "#fff");
            $("body").addClass("no-scroll");
            header.css("min-height", "110vh");
            hamburgerLines.css("background-color", "black");
            hamburgerLinesOther.css("background-color", "black");
            nameBusiness.css("display", "none");
            headerBottom.css("display", "flex");
            Navbarlogo.css("display", "none");
            LanguageIcon.css("display", "block");
        } else {
            header.css("background-color", "");
            $("body").removeClass("no-scroll");
            header.css("min-height", "");
            hamburgerLines.css("background-color", "#fff");
            hamburgerLinesOther.css("background-color", "#000");
            nameBusiness.css("display", "flex");
            headerBottom.css("display", "none");
            Navbarlogo.css("display", "block");
            LanguageIcon.css("display", "");
        }
    }

    hamburgerMenu.click(function () {
        $(this).toggleClass("active");
        $("#menu-user-interface").toggleClass("active");
        isMenuOpen = $("#menu-user-interface").hasClass("active");
        updateHamburgerStyles();
    });
});

$(".suggestion-section.telephone .suggestion-buttons").slick({
    infinite: false,
    slidesToShow: 4,
    slidesToScroll: 1,
    arrows: false,
    dots: true,
    variableWidth: true,
    responsive: [
        {
            breakpoint: 1025,
            settings: {
                slidesToShow: 1, // Adjust the number of slides shown
                slidesToScroll: 1, // Scroll one slide at a time
            },
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 1, // Show one slide for smaller screens
                slidesToScroll: 1,
            },
        },
    ],
});

$(".most-visited-destination").slick({
    infinite: false,
    slidesToShow: 4,
    slidesToScroll: 1,
    arrows: false,
    dots: true,
    variableWidth: true,
    responsive: [
        {
            breakpoint: 1025,
            settings: {
                slidesToShow: 1, // Adjust the number of slides shown
                slidesToScroll: 1, // Scroll one slide at a time
            },
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 1, // Show one slide for smaller screens
                slidesToScroll: 1,
            },
        },
    ],
});

$(".summer-events").slick({
    infinite: false,
    slidesToShow: 4,
    slidesToScroll: 1,
    arrows: false,
    dots: true,
    variableWidth: true,
    responsive: [
        {
            breakpoint: 1025,
            settings: {
                slidesToShow: 1, // Adjust the number of slides shown
                slidesToScroll: 1, // Scroll one slide at a time
            },
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 1, // Show one slide for smaller screens
                slidesToScroll: 1,
            },
        },
    ],
});

$(document).ready(function () {
    // Attach event handler to the remove icon
    $(document).on("click", ".remove-item-btn", function (e) {
        e.preventDefault();

        let itemId = $(this).data("id"); // Get the item ID

        // AJAX request
        $.ajax({
            url: "/remove-reservation",
            type: "POST",
            data: {
                umbrella_id: itemId,
                _token: $('meta[name="csrf-token"]').attr("content"), // CSRF token
            },
            success: function (response) {
                if (response.success) {
                    // Remove the specific item from the UI
                    $("#cart-item-" + itemId).remove();

                    // Update the total price
                    $(".total-cost p:last").text(
                        response.total.toLocaleString() + " ALL"
                    );

                    // Check if the cart is empty
                    if (response.reservations.length === 0) {
                        $(".bussiness-cart").html("<p>Your cart is empty.</p>");
                    }

                    // Prevent the dropdown from closing after removing an item
                    $(".dropdown-menu.dropdown-cart").show();
                } else {
                    alert("Failed to remove the item. Please try again.");
                }
            },
            error: function () {
                alert(
                    "An error occurred while removing the item. Please try again."
                );
            },
        });
    });
});

$(document).on("click", ".toggle-favorite", function () {
    const button = $(this);
    const beachId = button.data("beach-id");
    const isFavorite = button.data("is-favorite");
    const url = isFavorite ? "/favorite/remove" : "/favorite/add";
    const cardToRemove = button.closest(".all-card-reservation"); // Select the specific card to remove

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $.ajax({
        url: url,
        type: "POST",
        data: {
            beach_id: beachId,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.redirect) {
                window.location.href = response.redirect;
            } else if (response.success) {
                const icon = button.find("i");
                if (response.action === "added") {
                    button.data("is-favorite", true);
                    icon.removeClass("fa-regular").addClass("fa-solid");

                    // Show a toast message for adding to favorites
                    toastr.success("Beach added to favorites!");
                } else if (response.action === "removed") {
                    button.data("is-favorite", false);
                    icon.removeClass("fa-solid").addClass("fa-regular");

                    // Show a toast message for removing from favorites
                    toastr.info("Beach removed from favorites!");

                    if (window.location.pathname === "/user/te-preferuarat") {
                        cardToRemove.fadeOut(300, function () {
                            $(this).remove();

                            // Check if no favorite items remain
                            if ($(".all-card-reservation").length === 0) {
                                $(".list-user-favorites").show();
                                $(".white-background").hide();
                            }
                        });
                    }
                }
            } else {
                toastr.error(
                    response.message || "An unexpected error occurred."
                );
            }
        },
        error: function () {
            toastr.error("An error occurred. Please try again.");
        },
    });
});
