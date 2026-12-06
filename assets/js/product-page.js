document.addEventListener('DOMContentLoaded', function () {
    const qtyContainers = document.querySelectorAll('.e-atc-qty-button-holder .quantity');

    qtyContainers.forEach(container => {
        const input = container.querySelector('input.qty');
        if (!input) return;

        // Create minus button
        const minusBtn = document.createElement('button');
        minusBtn.type = 'button';
        minusBtn.className = 'qty-btn qty-minus';
        minusBtn.textContent = '−';

        // Create plus button
        const plusBtn = document.createElement('button');
        plusBtn.type = 'button';
        plusBtn.className = 'qty-btn qty-plus';
        plusBtn.textContent = '+';

        // Insert buttons around the input
        container.insertBefore(minusBtn, input);
        container.appendChild(plusBtn);

        // Decrease logic
        minusBtn.addEventListener('click', () => {
            const min = parseFloat(input.getAttribute('min')) || 1;
            const step = parseFloat(input.getAttribute('step')) || 1;
            const currentVal = parseFloat(input.value) || min;

            if (currentVal - step >= min) {
                input.value = currentVal - step;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        // Increase logic
        plusBtn.addEventListener('click', () => {
            const max = parseFloat(input.getAttribute('max')) || Infinity;
            const step = parseFloat(input.getAttribute('step')) || 1;
            const currentVal = parseFloat(input.value) || 1;

            if (currentVal + step <= max) {
                input.value = currentVal + step;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
});
