<?php include 'layouts/header.php'; ?>

<div class="container py-5">
    <div class="text-center mb-5 fade-in-up">
        <h2 class="fw-bold">Checkout</h2>
        <p class="text-muted">Complete your order</p>
    </div>

    <div class="row">
        <div class="col-lg-7 fade-in-up delay-100">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Shipping Information</h5>
                    <form id="checkout-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" placeholder="1234 Main St" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">State</label>
                                <select class="form-select" required>
                                    <option selected>Choose...</option>
                                    <option>California</option>
                                    <option>New York</option>
                                    <option>Texas</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Zip</label>
                                <input type="text" class="form-control" required>
                            </div>
                        </div>
                        
                        <h5 class="fw-bold mt-5 mb-4">Payment Method</h5>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="creditCard" checked>
                            <label class="form-check-label" for="creditCard">
                                Credit card
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="cod">
                            <label class="form-check-label" for="cod">
                                Cash on Delivery
                            </label>
                        </div>
                        
                        <div class="row g-3" id="card-details">
                            <div class="col-md-6">
                                <label class="form-label">Name on card</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Credit card number</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Expiration</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">CVV</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5 fade-in-up delay-200">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div id="checkout-items" class="mb-4">
                        <!-- Items injected via JS -->
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="checkout-subtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Delivery Fee</span>
                        <span class="fw-bold">$2.99</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Tax (5%)</span>
                        <span class="fw-bold" id="checkout-tax">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-primary" id="checkout-total">$0.00</span>
                    </div>
                    <button type="button" onclick="placeOrder()" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">Place Order</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function renderCheckout() {
        const itemsContainer = document.getElementById('checkout-items');
        const subtotalEl = document.getElementById('checkout-subtotal');
        const taxEl = document.getElementById('checkout-tax');
        const totalEl = document.getElementById('checkout-total');
        
        if (cart.length === 0) {
            window.location.href = 'menu.php';
            return;
        }
        
        let html = '';
        let subtotal = 0;
        
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            
            html += `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">${item.title} x ${item.quantity}</span>
                    <span class="fw-bold">$${itemTotal.toFixed(2)}</span>
                </div>
            `;
        });
        
        itemsContainer.innerHTML = html;
        
        const tax = subtotal * 0.05;
        const total = subtotal + 2.99 + tax;
        
        subtotalEl.innerText = formatCurrency(subtotal);
        taxEl.innerText = formatCurrency(tax);
        totalEl.innerText = formatCurrency(total);
    }
    
    function placeOrder() {
        const form = document.getElementById('checkout-form');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        Swal.fire({
            icon: 'success',
            title: 'Order Placed!',
            text: 'Thank you for your order. Your food is on the way!',
            confirmButtonColor: '#FF9F43',
            confirmButtonText: 'Back to Home'
        }).then((result) => {
            if (result.isConfirmed) {
                localStorage.removeItem('foodCart');
                window.location.href = 'index.php';
            }
        });
    }
    
    window.addEventListener('load', renderCheckout);
</script>

<?php include 'layouts/footer.php'; ?>
