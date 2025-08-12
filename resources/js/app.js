// import './bootstrap';
// import 'bootstrap';
// import './task.js';
// import './user.js';
import './echo'; // Sets up window.Echo
import './task';

document.addEventListener("DOMContentLoaded", function () {
    // Function to generate random numbers and update the captcha
    function generateCaptcha() {
        const num1 = Math.floor(Math.random() * 10); // 0-9
        const num2 = Math.floor(Math.random() * 10); // 0-9
        const equation = `${num1} + ${num2}`;
        const answer = num1 + num2;
        const captchaEquation = document.getElementById('captcha-equation');
        const captchaAnswer = document.getElementById('captcha-answer');

        if (captchaEquation && captchaAnswer) {
            captchaEquation.innerText = equation;
            captchaAnswer.value = answer;
        }
    }

    // Initial captcha generation
    generateCaptcha();

    // Add event listener for the refresh icon
    const refreshIcon = document.querySelector('.captcha-refresh');
    if (refreshIcon) {
        refreshIcon.addEventListener('click', function (e) {
            e.preventDefault();
            generateCaptcha();
        });
    }
    // Auto-hide alerts
    setTimeout(function () {
        document.querySelectorAll('.alert').forEach(function (el) {
            el.style.display = 'none';
        });
    }, 2000);

    const icon = document.getElementById('resetFilters');
//     icon.addEventListener('click', function () {
//       icon.classList.add('rotate');
//       setTimeout(() => icon.classList.remove('rotate'), 400); // reset after animation
//     });
});
