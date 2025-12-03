// Cart Logic
let cart = JSON.parse(localStorage.getItem('foodCart')) || [];

function updateCartCount() {
    const count = cart.reduce((acc, item) => acc + item.quantity, 0);
    const badge = document.getElementById('cart-badge');
    if (badge) {
        badge.innerText = count;
        badge.style.display = count > 0 ? 'inline-block' : 'none';
    }
}

function addToCart(id, title, price, image) {
    const existingItem = cart.find(item => item.id === id);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ id, title, price, image, quantity: 1 });
    }
    localStorage.setItem('foodCart', JSON.stringify(cart));
    updateCartCount();
    
    Swal.fire({
        icon: 'success',
        title: 'Added to Cart!',
        text: `${title} has been added to your cart.`,
        confirmButtonColor: '#FF9F43',
        timer: 1500,
        showConfirmButton: false
    });
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    localStorage.setItem('foodCart', JSON.stringify(cart));
    updateCartCount();
    renderCart(); // Function to be defined in cart.php script block if needed, or reload
}

function updateQuantity(id, change) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(id);
        } else {
            localStorage.setItem('foodCart', JSON.stringify(cart));
            updateCartCount();
            renderCart();
        }
    }
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount);
}

document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    
    // Animation trigger
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    });
});
