// You can add custom JS animations or effects here
// Example: bounce buttons on hover
const buttons = document.querySelectorAll('a.btn');
buttons.forEach(btn => {
    btn.addEventListener('mouseenter', () => {
        btn.classList.add('animate__animated', 'animate__pulse');
    });
    btn.addEventListener('mouseleave', () => {
        btn.classList.remove('animate__animated', 'animate__pulse');
    });
});
