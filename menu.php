<?php include 'layouts/header.php'; ?>

<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h1 class="fw-bold">Our Menu</h1>
            <p class="text-muted">Discover our delicious range of foods</p>
        </div>

        <!-- Filters -->
        <div class="d-flex justify-content-center gap-2 mb-5 flex-wrap fade-in-up delay-100">
            <button class="btn btn-primary active rounded-pill px-4">All</button>
            <button class="btn btn-outline-primary rounded-pill px-4">Burgers</button>
            <button class="btn btn-outline-primary rounded-pill px-4">Pizza</button>
            <button class="btn btn-outline-primary rounded-pill px-4">Sushi</button>
            <button class="btn btn-outline-primary rounded-pill px-4">Drinks</button>
        </div>

        <div class="row g-4">
            <!-- Item 1 -->
            <div class="col-lg-3 col-md-6 fade-in-up delay-100">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Burger">
                    <div class="card-body">
                        <h5 class="card-title">Classic Beef Burger</h5>
                        <p class="text-muted small text-truncate">Angus beef patty, cheddar cheese, lettuce, tomato.</p>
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
            <div class="col-lg-3 col-md-6 fade-in-up delay-100">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Pizza">
                    <div class="card-body">
                        <h5 class="card-title">Pepperoni Pizza</h5>
                        <p class="text-muted small text-truncate">Mozzarella cheese, tomato sauce, spicy pepperoni.</p>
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
            <div class="col-lg-3 col-md-6 fade-in-up delay-200">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Salad">
                    <div class="card-body">
                        <h5 class="card-title">Greek Salad</h5>
                        <p class="text-muted small text-truncate">Fresh cucumbers, tomatoes, feta cheese, olives.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$9.99</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(3, 'Greek Salad', 9.99, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Item 4 -->
            <div class="col-lg-3 col-md-6 fade-in-up delay-200">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Sushi">
                    <div class="card-body">
                        <h5 class="card-title">Salmon Nigiri</h5>
                        <p class="text-muted small text-truncate">Fresh salmon over seasoned sushi rice.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$8.50</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(4, 'Salmon Nigiri', 8.50, 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Item 5 -->
            <div class="col-lg-3 col-md-6 fade-in-up delay-300">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1551024709-8f23befc6f87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Drink">
                    <div class="card-body">
                        <h5 class="card-title">Iced Coffee</h5>
                        <p class="text-muted small text-truncate">Cold brewed coffee with milk and ice.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$4.50</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(5, 'Iced Coffee', 4.50, 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Item 6 -->
            <div class="col-lg-3 col-md-6 fade-in-up delay-300">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1628840042765-356cda07504e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Pizza">
                    <div class="card-body">
                        <h5 class="card-title">Veggie Pizza</h5>
                        <p class="text-muted small text-truncate">Bell peppers, onions, mushrooms, olives.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$14.99</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(6, 'Veggie Pizza', 14.99, 'https://images.unsplash.com/photo-1628840042765-356cda07504e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Item 7 -->
             <div class="col-lg-3 col-md-6 fade-in-up delay-300">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Burger">
                    <div class="card-body">
                        <h5 class="card-title">Chicken Burger</h5>
                        <p class="text-muted small text-truncate">Grilled chicken breast, lettuce, mayo.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$11.50</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(7, 'Chicken Burger', 11.50, 'https://images.unsplash.com/photo-1550547660-d9450f859349?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Item 8 -->
             <div class="col-lg-3 col-md-6 fade-in-up delay-300">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Drink">
                    <div class="card-body">
                        <h5 class="card-title">Berry Smoothie</h5>
                        <p class="text-muted small text-truncate">Mixed berries, yogurt, honey.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price">$6.99</span>
                            <button class="btn btn-primary btn-sm rounded-circle p-2" onclick="addToCart(8, 'Berry Smoothie', 6.99, 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <nav class="mt-5 d-flex justify-content-center">
            <ul class="pagination">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
