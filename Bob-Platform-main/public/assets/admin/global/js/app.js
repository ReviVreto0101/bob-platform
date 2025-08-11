$(document).ready(function(){
    $('img.password-eye').on('click', function() {
        var passwordInput = $('input#password');
        var inputType = passwordInput.attr('type');
    
        if (inputType === 'password') {
            passwordInput.attr('type', 'text');
        } else {
            passwordInput.attr('type', 'password');
        }
    });
});