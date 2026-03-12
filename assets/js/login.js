let currentIndex = 0;
const slides = document.querySelectorAll('.slide');
const dots   = document.querySelectorAll('.dot');

function goToSlide(index) {
    slides[currentIndex].classList.remove('active');
    dots[currentIndex].classList.remove('active');

    currentIndex = index;

    slides[currentIndex].classList.add('active');
    dots[currentIndex].classList.add('active');
}

dots.forEach(function(dot, i) {
    dot.addEventListener('click', function() {
        goToSlide(i);
    });
});

function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');

    if (input.type === 'password') {
        input.type     = 'text';
        icon.className = 'fa fa-eye-slash';
    } else {
        input.type     = 'password';
        icon.className = 'fa fa-eye';
    }
}



