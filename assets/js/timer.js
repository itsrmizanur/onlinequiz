document.addEventListener("DOMContentLoaded", function () {
    const timerDisplay = document.getElementById("timer");
    if (!timerDisplay) return;

    let timeLeft = parseInt(timerDisplay.getAttribute("data-seconds"));

    const countdown = setInterval(function () {
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;

        seconds = seconds < 10 ? "0" + seconds : seconds;

        timerDisplay.textContent = `${minutes}:${seconds}`;

        if (timeLeft <= 0) {
            clearInterval(countdown);
            alert("Time is up! Your quiz is being submitted.");
            document.querySelector("form").submit(); // Auto-submit the form
        }

        timeLeft--;
    }, 1000);
});
