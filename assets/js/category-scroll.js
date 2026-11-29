document.addEventListener('DOMContentLoaded', function () {
    const containers = document.querySelectorAll('.marketco-category-scroll');

    containers.forEach(container => {
        // Target inner Elementor flexbox wrapper if it exists, otherwise the container itself
        const slider = container.querySelector(':scope > .e-con-inner') || container;

        let isDown = false;
        let startX;
        let scrollLeft;
        let hasDragged = false;

        slider.addEventListener('mousedown', (e) => {
            // Only trigger on left-click
            if (e.button !== 0) return;
            isDown = true;
            hasDragged = false;
            slider.classList.add('is-dragging');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('is-dragging');
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('is-dragging');
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 1.5; // Drag speed multiplier
            
            // Flag as dragged if moved more than 5px so links don't accidentally open
            if (Math.abs(walk) > 5) {
                hasDragged = true;
            }
            slider.scrollLeft = scrollLeft - walk;
        });

        // Prevent clicking a category link if the user was dragging
        slider.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);
    });
});