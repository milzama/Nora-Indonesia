document.addEventListener('DOMContentLoaded', () => {

    /* -----------------------------------------------------------
       1. Scroll Triggered Fade-In Observer
    ----------------------------------------------------------- */
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.15
    };

    const scrollObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.scroll-reveal').forEach(el => {
        scrollObserver.observe(el);
    });

    /* -----------------------------------------------------------
       2. Fabric Drape Cursor Effect (Hero Section)
    ----------------------------------------------------------- */
    const heroSection = document.getElementById('hero-section');
    if (heroSection) {
        let isDrawing = false;
        
        heroSection.addEventListener('mousemove', (e) => {
            if (isDrawing) return;
            isDrawing = true;

            // Throttle drawing slightly to avoid too many DOM elements
            setTimeout(() => {
                const trail = document.createElement('div');
                trail.className = 'fabric-trail';
                trail.style.left = e.clientX + 'px';
                trail.style.top = e.clientY + 'px';
                
                // Randomize size slightly for more organic feel
                const size = Math.random() * 20 + 30; // 30-50px
                trail.style.width = size + 'px';
                trail.style.height = size + 'px';

                document.body.appendChild(trail);

                // Trigger animation in the next frame
                requestAnimationFrame(() => {
                    trail.classList.add('fade');
                });

                // Remove after animation completes
                setTimeout(() => {
                    trail.remove();
                }, 800);

                isDrawing = false;
            }, 50);
        });
    }

    /* -----------------------------------------------------------
       3. Add to Cart "Fly" Animation
    ----------------------------------------------------------- */
    const cartForms = document.querySelectorAll('.quick-add-form');
    const cartIcon = document.getElementById('cart-icon-nav');

    if (cartIcon && cartForms.length > 0) {
        cartForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Pause submission

                const productCard = form.closest('.product-card');
                if (!productCard) {
                    form.submit();
                    return;
                }

                const imgElement = productCard.querySelector('img');
                if (!imgElement) {
                    form.submit();
                    return;
                }

                // Get coordinates
                const imgRect = imgElement.getBoundingClientRect();
                const cartRect = cartIcon.getBoundingClientRect();

                // Create clone
                const clone = imgElement.cloneNode(true);
                clone.className = 'fly-to-cart';
                clone.style.top = imgRect.top + 'px';
                clone.style.left = imgRect.left + 'px';
                clone.style.width = imgRect.width + 'px';
                clone.style.height = imgRect.height + 'px';
                document.body.appendChild(clone);

                // Trigger reflow
                clone.getBoundingClientRect();

                // Animate clone to cart icon
                clone.style.top = (cartRect.top + cartRect.height / 2 - 20) + 'px';
                clone.style.left = (cartRect.left + cartRect.width / 2 - 20) + 'px';
                clone.style.width = '40px';
                clone.style.height = '40px';
                clone.style.opacity = '0.2';
                clone.style.transform = 'scale(0.5)';

                // Give it some visual feedback on the cart icon
                setTimeout(() => {
                    cartIcon.classList.add('scale-125', 'text-terracotta-500');
                    setTimeout(() => cartIcon.classList.remove('scale-125', 'text-terracotta-500'), 300);
                }, 500);

                // Wait for animation to finish, then submit form
                setTimeout(() => {
                    clone.remove();
                    form.submit();
                }, 600);
            });
        });
    }

});

/* -----------------------------------------------------------
   4. Number Counter Animation Function (For Alpine/Global)
----------------------------------------------------------- */
window.animateCounter = function(element, target, duration = 2000) {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        
        // Easing function for smooth slowdown
        const easeOutQuad = 1 - (1 - progress) * (1 - progress);
        const currentCount = Math.floor(easeOutQuad * target);
        
        // Add formatting (commas for thousands)
        element.innerText = currentCount.toLocaleString('en-US');
        
        if (progress < 1) {
            window.requestAnimationFrame(step);
        } else {
            element.innerText = target.toLocaleString('en-US');
            // If there's a '+' we can append it if specified, or handle it via HTML
        }
    };
    window.requestAnimationFrame(step);
};
