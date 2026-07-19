// ===== NAVBAR SCROLL EFFECT =====
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.boxShadow = '0 8px 30px rgba(0, 20, 30, 0.15)';
        navbar.style.transition = '0.3s';
    } else {
        navbar.style.boxShadow = '0 4px 20px rgba(0, 20, 30, 0.08)';
    }
});

// ===== ADD TO CART BUTTON ANIMATION =====
document.querySelectorAll('.btn-add-to-cart').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const icon = this.querySelector('i');
        icon.classList.remove('fa-cart-plus');
        icon.classList.add('fa-spinner', 'fa-spin');
        
        setTimeout(() => {
            icon.classList.remove('fa-spinner', 'fa-spin');
            icon.classList.add('fa-check');
            this.style.background = '#28a745';
            this.style.color = '#fff';
            this.textContent = ' Added!';
        }, 800);
    });
});

// ===== SMOOTH SCROLL =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});