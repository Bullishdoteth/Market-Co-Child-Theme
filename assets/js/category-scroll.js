document.addEventListener('DOMContentLoaded', function () {
    const containers = document.querySelectorAll('.marketco-category-scroll');

    containers.forEach(container => {
        // Prevent duplicate initialization
        if (container.parentElement.classList.contains('marketco-scroll-wrapper')) return;

        // Target Elementor's inner flex wrapper if present, otherwise the container itself
        const slider = container.querySelector(':scope > .e-con-inner') || container;

        // Create outer wrapper so arrows stay fixed while content scrolls
        const wrapper = document.createElement('div');
        wrapper.className = 'marketco-scroll-wrapper';
        container.parentNode.insertBefore(wrapper, container);
        wrapper.appendChild(container);

        // Create Left & Right Buttons
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'marketco-nav-arrow prev is-hidden';
        prevBtn.setAttribute('aria-label', 'Scroll left');
        prevBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>';

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'marketco-nav-arrow next';
        nextBtn.setAttribute('aria-label', 'Scroll right');
        nextBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>';

        wrapper.appendChild(prevBtn);
        wrapper.appendChild(nextBtn);

        // Scroll distance per click (approx. 3 category items)
        const scrollStep = 276;

        prevBtn.addEventListener('click', () => {
            slider.scrollBy({ left: -scrollStep, behavior: 'smooth' });
        });

        nextBtn.addEventListener('click', () => {
            slider.scrollBy({ left: scrollStep, behavior: 'smooth' });
        });

        // Show/hide arrows based on scroll position
        const updateArrows = () => {
            const maxScroll = slider.scrollWidth - slider.clientWidth;
            
            // Hide both if all items already fit on screen
            if (maxScroll <= 2) {
                prevBtn.classList.add('is-hidden');
                nextBtn.classList.add('is-hidden');
                return;
            }

            prevBtn.classList.toggle('is-hidden', slider.scrollLeft <= 2);
            nextBtn.classList.toggle('is-hidden', slider.scrollLeft >= maxScroll - 2);
        };

        slider.addEventListener('scroll', updateArrows, { passive: true });
        window.addEventListener('resize', updateArrows);
        
        // Initial check after layout settles
        setTimeout(updateArrows, 150);
    });
});