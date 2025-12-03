<?php include 'layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in-up">
                <h1 class="hero-title">Delicious Food <br> <span>Delivered To You</span></h1>
                <p class="lead text-muted mb-4">Experience the best food delivery service with a wide range of cuisines. Fast, fresh, and reliable.</p>
                <div class="d-flex gap-3">
                    <a href="menu.php" class="btn btn-primary btn-lg px-4">Order Now</a>
                    <a href="#popular" class="btn btn-outline-primary btn-lg px-4">View Menu</a>
                </div>
                <div class="mt-5 d-flex gap-4">
                    <div>
                        <h3 class="fw-bold mb-0">30+</h3>
                        <small class="text-muted">Min Delivery</small>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">500+</h3>
                        <small class="text-muted">Restaurants</small>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">10k+</h3>
                        <small class="text-muted">Happy Customers</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center fade-in-up delay-200">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Delicious Food" class="img-fluid rounded-circle hero-img shadow-lg" style="width: 500px; height: 500px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h5 class="text-primary fw-bold text-uppercase">Categories</h5>
            <h2 class="fw-bold">What's on your mind?</h2>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 fade-in-up delay-100">
                <div class="category-item">
                    <div class="category-icon">🍔</div>
                    <h5 class="fw-bold">Burgers</h5>
                    <p class="text-muted small mb-0">Juicy & Cheesy</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up delay-200">
                <div class="category-item">
                    <div class="category-icon">🍕</div>
                    <h5 class="fw-bold">Pizza</h5>
                    <p class="text-muted small mb-0">Fresh from oven</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up delay-300">
                <div class="category-item">
                    <div class="category-icon">🍣</div>
                    <h5 class="fw-bold">Sushi</h5>
                    <p class="text-muted small mb-0">Fresh Japanese</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up delay-300">
                <div class="category-item">
                    <div class="category-icon">🥗</div>
                    <h5 class="fw-bold">Healthy</h5>
                    <p class="text-muted small mb-0">Green & Fresh</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Items Section -->
<section id="popular" class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 fade-in-up">
            <div>
                <h5 class="text-primary fw-bold text-uppercase">Popular</h5>
                <h2 class="fw-bold">Top Rated Dishes</h2>
            </div>
            <a href="menu.php" class="btn btn-outline-primary">View All</a>
        </div>
        <div class="row g-4">
            <!-- Item 1 -->
            <div class="col-lg-4 col-md-6 fade-in-up delay-100">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Burger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">Classic Beef Burger</h5>
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill small"></i> 4.8</span>
                        </div>
                        <p class="text-muted small">Angus beef patty, cheddar cheese, lettuce, tomato, special sauce.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$12.99</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(1, 'Classic Beef Burger', 12.99, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Item 2 -->
            <div class="col-lg-4 col-md-6 fade-in-up delay-200">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Pizza">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">Pepperoni Pizza</h5>
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill small"></i> 4.9</span>
                        </div>
                        <p class="text-muted small">Mozzarella cheese, tomato sauce, spicy pepperoni slices.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$15.99</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(2, 'Pepperoni Pizza', 15.99, 'https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="col-lg-4 col-md-6 fade-in-up delay-300">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Salad">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">Greek Salad</h5>
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill small"></i> 4.7</span>
                        </div>
                        <p class="text-muted small">Fresh cucumbers, tomatoes, feta cheese, olives, olive oil.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$9.99</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(3, 'Greek Salad', 9.99, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Promo Section -->
<section class="py-5">
    <div class="container">
        <div class="bg-primary rounded-4 p-5 text-white text-center position-relative overflow-hidden fade-in-up">
            <div class="position-relative z-1">
                <h2 class="fw-bold display-5 mb-3">Get 20% Off Your First Order</h2>
                <p class="lead mb-4">Use code <strong>WELCOME20</strong> at checkout. Valid for new customers only.</p>
                <a href="menu.php" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-pill">Order Now</a>
            </div>
            <!-- Decorative circles -->
            <div class="position-absolute top-0 start-0 translate-middle rounded-circle bg-white opacity-10" style="width: 300px; height: 300px;"></div>
            <div class="position-absolute bottom-0 end-0 translate-middle-x rounded-circle bg-white opacity-10" style="width: 400px; height: 400px;"></div>
        </div>
    </div>
</section>

<?php include 'layouts/footer.php'; ?>
