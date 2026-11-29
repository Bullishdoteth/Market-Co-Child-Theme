
document.addEventListener('DOMContentLoaded', function () {

    function initMarketcoProductSliders() {

        const containers = document.querySelectorAll(
            '.marketco-product-scroll'
        );

        containers.forEach(container => {

            // Prevent duplicate initialization
            if (container.dataset.marketcoInitialized === 'true') {
                return;
            }

            // Target WooCommerce scrolling viewport
            const slider = container.querySelector(
                '.woocommerce'
            );

            const products = slider?.querySelector('ul.products');

            if (!slider || !products) return;

            container.dataset.marketcoInitialized = 'true';

            // Create navigation wrapper
            const wrapper = document.createElement('div');
            wrapper.className = 'marketco-product-scroll-wrapper';

            slider.parentNode.insertBefore(wrapper, slider);
            wrapper.appendChild(slider);

            // Create navigation buttons
            const prevBtn = document.createElement('button');

            prevBtn.type = 'button';
            prevBtn.className =
                'marketco-product-arrow prev is-hidden';

            prevBtn.setAttribute('aria-label', 'Scroll products left');

            prevBtn.innerHTML = `
                <svg width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            `;

            const nextBtn = document.createElement('button');

            nextBtn.type = 'button';
            nextBtn.className = 'marketco-product-arrow next';

            nextBtn.setAttribute('aria-label', 'Scroll products right');

            nextBtn.innerHTML = `
                <svg width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            `;

            wrapper.appendChild(prevBtn);
            wrapper.appendChild(nextBtn);

            // Scroll approximately 3 product cards
            const scrollStep = 666;

            prevBtn.addEventListener('click', function () {
                slider.scrollBy({
                    left: -scrollStep,
                    behavior: 'smooth'
                });
            });

            nextBtn.addEventListener('click', function () {
                slider.scrollBy({
                    left: scrollStep,
                    behavior: 'smooth'
                });
            });

            // Update arrow visibility
            function updateArrows() {

                const maxScroll =
                    slider.scrollWidth - slider.clientWidth;

                if (maxScroll <= 2) {
                    prevBtn.classList.add('is-hidden');
                    nextBtn.classList.add('is-hidden');
                    return;
                }

                prevBtn.classList.toggle(
                    'is-hidden',
                    slider.scrollLeft <= 2
                );

                nextBtn.classList.toggle(
                    'is-hidden',
                    slider.scrollLeft >= maxScroll - 2
                );
            }

            slider.addEventListener(
                'scroll',
                updateArrows,
                { passive: true }
            );

            window.addEventListener('resize', updateArrows);

            // Observe changes in available width
            if ('ResizeObserver' in window) {
                const resizeObserver = new ResizeObserver(updateArrows);
                resizeObserver.observe(slider);
            }

            // Initial check after rendering
            requestAnimationFrame(updateArrows);
            setTimeout(updateArrows, 300);

        });
    }

    // Initial page load
    initMarketcoProductSliders();

    // Elementor frontend initialization
    if (window.jQuery) {
        jQuery(window).on('elementor/frontend/init', function () {
            initMarketcoProductSliders();
        });
    }

});
