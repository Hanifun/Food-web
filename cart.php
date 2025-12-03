<?php include 'layouts/header.php'; ?>

<div class="container py-5">
    <h2 class="fw-bold mb-4 fade-in-up">Your Cart</h2>
    
    <div class="row">
        <div class="col-lg-8 fade-in-up delay-100">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div id="cart-items">
                        <!-- Cart items will be injected here via JS -->
                        <div class="text-center py-5">
                            <p class="text-muted">Your cart is empty.</p>
                            <a href="menu.php" class="btn btn-primary">Start Ordering</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mt-4 mt-lg-0 fade-in-up delay-200">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="cart-subtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Delivery Fee</span>
                        <span class="fw-bold">$2.99</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Tax (5%)</span>
                        <span class="fw-bold" id="cart-tax">$0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-primary" id="cart-total">$0.00</span>
                    </div>
                    <a href="checkout.php" id="checkout-btn" class="btn btn-primary w-100 py-2 rounded-pill disabled">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Inline script to render cart items since it's specific to this page
    function renderCart() {
        const cartItemsContainer = document.getElementById('cart-items');
        const subtotalEl = document.getElementById('cart-subtotal');
        const taxEl = document.getElementById('cart-tax');
        const totalEl = document.getElementById('cart-total');
        const checkoutBtn = document.getElementById('checkout-btn');
        
        if (cart.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-cart-x display-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3">Your cart is empty.</p>
                    <a href="menu.php" class="btn btn-primary mt-2">Start Ordering</a>
                </div>
            `;
            subtotalEl.innerText = '$0.00';
            taxEl.innerText = '$0.00';
            totalEl.innerText = '$0.00';
            checkoutBtn.classList.add('disabled');
            return;
        }
        
        let html = '';
        let subtotal = 0;
        
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            
            html += `
                <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                    <img src="${item.image}" alt="${item.title}" class="rounded-3" style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="ms-3 flex-grow-1">
                        <h6 class="fw-bold mb-1">${item.title}</h6>
                        <p class="text-primary fw-bold mb-0">$${item.price}</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-outline-secondary rounded-circle" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span class="fw-bold" style="width: 20px; text-center;">${item.quantity}</span>
                        <button class="btn btn-sm btn-outline-secondary rounded-circle" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                    <button class="btn btn-link text-danger ms-3" onclick="removeFromCart(${item.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
        });
        
        cartItemsContainer.innerHTML = html;
        
        const tax = subtotal * 0.05;
        const total = subtotal + 2.99 + tax;
        
        subtotalEl.innerText = formatCurrency(subtotal);
        taxEl.innerText = formatCurrency(tax);
        totalEl.innerText = formatCurrency(total);
        checkoutBtn.classList.remove('disabled');
    }
    
    // Call renderCart when page loads (after script.js has loaded cart)
    window.addEventListener('load', renderCart);
</script>

<?php include 'layouts/footer.php'; ?>
