/**
 * Custom JavaScript for Syrina Bee Honey Shop
 */

document.addEventListener('DOMContentLoaded', function() {
    // Update cart count animation
    const cartCount = document.querySelector('.cart-count');
    if (cartCount && parseInt(cartCount.textContent) > 0) {
        cartCount.classList.add('has-items');
    }
    
    // Quantity buttons on cart page
    const qtyInputs = document.querySelectorAll('.cart-table .qty-input');
    qtyInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            // Auto-submit could be added here
        });
    });
    
    // Smooth scroll to top
    const scrollToTop = document.createElement('button');
    scrollToTop.innerHTML = '<i class="fa fa-arrow-up"></i>';
    scrollToTop.className = 'scroll-to-top';
    document.body.appendChild(scrollToTop);
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTop.classList.add('show');
        } else {
            scrollToTop.classList.remove('show');
        }
    });
    
    scrollToTop.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Add to cart animation
    const addToCartBtns = document.querySelectorAll('.cart-btn, .add-to-cart-btn');
    addToCartBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            // Show feedback
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-check"></i> Ajouté!';
            setTimeout(function() {
                btn.innerHTML = originalText;
            }, 1500);
        });
    });
});

// Add CSS for scroll to top button
const style = document.createElement('style');
style.textContent = `
    .scroll-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 45px;
        height: 45px;
        background: #f5a623;
        color: #fff;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s;
        z-index: 999;
    }
    
    .scroll-to-top.show {
        opacity: 1;
        visibility: visible;
    }
    
    .scroll-to-top:hover {
        background: #e09000;
        transform: translateY(-3px);
    }
    
    .cart-count.has-items {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
`;
document.head.appendChild(style);
