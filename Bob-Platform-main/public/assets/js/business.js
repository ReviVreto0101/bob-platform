document.addEventListener("DOMContentLoaded", function(event) {
    const toggle = document.getElementById('header-toggle');
    const nav = document.getElementById('nav-list');
    const bodypd = document.getElementById('body-pd');

    if (toggle && nav && bodypd) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('show');
            toggle.classList.toggle('bx-x');
            bodypd.classList.toggle('body-pd');
        });
    }
    nav.addEventListener('mouseover', () => {
        nav.classList.add('show');
        bodypd.classList.add('body-pd');
    });

    nav.addEventListener('mouseout', () => {
        nav.classList.remove('show');
        bodypd.classList.remove('body-pd');
    });
});

$(document).ready(function() {
    var header = $('.header-mobile');
    var isMenuOpen = false;
    var hamburgerMenu = $('#hamburger-menu');
    var hamburgerLines = $('#hamburger-menu .line');
    var nameBusiness = $('.name-business');
    var headerBottom = $('.header-open-bottom');
    // Function to handle the hamburger menu styles
    function updateHamburgerStyles() {
        if (isMenuOpen) {
            header.css('background-color', '#fff');
            $('body').addClass('no-scroll');
            header.css('min-height', '110vh');
            hamburgerLines.css('background-color', 'black');
            nameBusiness.css('display', 'none');
            headerBottom.css('display', 'block');
        } else {
            header.css('background-color', '');
            $('body').removeClass('no-scroll');
            header.css('min-height', '');
            nameBusiness.css('display', 'flex');
            headerBottom.css('display', 'none');
        }
    }

    hamburgerMenu.click(function() {
        $(this).toggleClass('active');
        $('#menu-business-sidebar').toggleClass('active');
        isMenuOpen = $('#menu-business-sidebar').hasClass('active');
        updateHamburgerStyles(); 
    });


});

$(document).ready(function() {
    $('.search-icon').on('click', function() {
        const $searchInput = $('#searchInput');
        
        // Toggle visibility of the search field
        $searchInput.toggleClass('hidden');
        
        // Focus the input field if it's made visible
        if (!$searchInput.hasClass('hidden')) {
            $searchInput.focus();
        }
    });
    
    // Optional: Hide the input field when clicking outside
    $(document).on('click', function(event) {
        if (!$(event.target).closest('#SubmitForm').length) {
            $('#searchInput').addClass('hidden');
        }
    });
});
