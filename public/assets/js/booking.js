// Seat selection uses event delegation so the handler remains valid for dynamic seat grids.
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('booking-form');
    if (!form) return;

    const seatInput = document.getElementById('seat_number');
    const display = document.getElementById('selected-seat');
    const confirmBtn = document.getElementById('confirm-btn');

    form.addEventListener('click', (event) => {
        const button = event.target.closest('.seat-btn.free');
        if (!button || !form.contains(button)) return;

        form.querySelectorAll('.seat-btn.selected').forEach((selected) => {
            selected.classList.remove('selected');
            selected.classList.add('free');
        });

        button.classList.remove('free');
        button.classList.add('selected');
        seatInput.value = button.dataset.seat || '';
        display.textContent = seatInput.value ? `#${seatInput.value}` : '—';
        confirmBtn.disabled = !seatInput.value;
    });

    form.addEventListener('submit', (event) => {
        if (!seatInput.value) {
            event.preventDefault();
            display.textContent = 'Please choose a seat';
            confirmBtn.disabled = true;
        }
    });
});
