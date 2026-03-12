function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);

    if (input.type === 'password') {
        input.type     = 'text';
        icon.className = 'fa fa-eye-slash';
    } else {
        input.type     = 'password';
        icon.className = 'fa fa-eye';
    }
}



