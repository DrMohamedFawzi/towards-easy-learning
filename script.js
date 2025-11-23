document.addEventListener('DOMContentLoaded', () => {
  const timers = document.querySelectorAll('.timer[data-duration]');
  timers.forEach((timer) => {
    const minutes = parseInt(timer.dataset.duration, 10);
    let remaining = minutes * 60;

    const tick = () => {
      const m = String(Math.floor(remaining / 60)).padStart(2, '0');
      const s = String(remaining % 60).padStart(2, '0');
      timer.textContent = `${m}:${s}`;

      if (remaining > 0) {
        remaining -= 1;
      } else {
        timer.classList.add('timer-finished');
        timer.textContent = 'Time up!';
        clearInterval(interval);
      }
    };

    tick();
    const interval = setInterval(tick, 1000);
  });
});

