const cards = document.querySelectorAll('.card');

cards.forEach(function(card) {
    card.addEventListener('click', function() {
        card.classList.toggle('flipped');
    });
});


const timerDisplay = document.getElementById('timer');

let seconds = 0;

setInterval(function() {
    seconds++;
    timerDisplay.textContent = seconds + 's';
}, 1000);