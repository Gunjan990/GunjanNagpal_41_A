<?php
    $pageTitle = "Menu - Foodie";
    include 'includes/header.php';
?>

<h1>Our Delicious <span class="highlight">Menu</span> 📖</h1>
<p class="section-subtitle">Explore our complete collection of amazing dishes!</p>

<!-- Veg Section -->
<section class="menu-section">
    <h2>🥦 Veg Specials</h2>
    <div class="menu-grid">

        <div class="menu-item">
            <span class="menu-badge badge-popular">🔥 Popular</span>
            <div class="item-emoji">🧆</div>
            <h3 class="item-name">Paneer Tikka</h3>
            <p class="item-desc">Grilled paneer cubes with mint chutney. Spicy & healthy.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹249</span>
                <span class="item-rating">⭐ 4.8</span>
            </div>
        </div>

        <div class="menu-item">
            <span class="menu-badge badge-special">👨‍🍳 Chef's Pick</span>
            <div class="item-emoji">🍛</div>
            <h3 class="item-name">Veg Biryani</h3>
            <p class="item-desc">Aromatic rice with spicy vegetables. Pure comfort food.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹279</span>
                <span class="item-rating">⭐ 4.9</span>
            </div>
        </div>

        <div class="menu-item">
            <div class="item-emoji">🍕</div>
            <h3 class="item-name">Cheese Chilli Pizza</h3>
            <p class="item-desc">Loaded cheese pizza with jalapeños. Ultimate indulgence.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹349</span>
                <span class="item-rating">⭐ 4.6</span>
            </div>
        </div>

        <div class="menu-item">
            <span class="menu-badge badge-new">✨ New</span>
            <div class="item-emoji">🥗</div>
            <h3 class="item-name">Quinoa Bowl</h3>
            <p class="item-desc">Healthy quinoa with fresh veggies and avocado.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹299</span>
                <span class="item-rating">⭐ 4.7</span>
            </div>
        </div>

        <div class="menu-item">
            <div class="item-emoji">🍝</div>
            <h3 class="item-name">Pasta Alfredo</h3>
            <p class="item-desc">Creamy pasta with parmesan and garlic. Comfort classic.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹319</span>
                <span class="item-rating">⭐ 4.8</span>
            </div>
        </div>

        <div class="menu-item">
            <div class="item-emoji">🧄</div>
            <h3 class="item-name">Garlic Bread</h3>
            <p class="item-desc">Crispy bread with mozzarella and garlic butter.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹189</span>
                <span class="item-rating">⭐ 4.5</span>
            </div>
        </div>

    </div>
</section>

<!-- Non-Veg Section -->
<section class="menu-section">
    <h2>🍗 Non-Veg Specials</h2>
    <div class="menu-grid">

        <div class="menu-item">
            <span class="menu-badge badge-popular">🔥 Popular</span>
            <div class="item-emoji">🍗</div>
            <h3 class="item-name">Peri Peri Chicken</h3>
            <p class="item-desc">Grilled chicken with fiery peri peri. Spicy & lean.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹329</span>
                <span class="item-rating">⭐ 4.9</span>
            </div>
        </div>

        <div class="menu-item">
            <span class="menu-badge badge-special">👨‍🍳 Chef's Pick</span>
            <div class="item-emoji">🍚</div>
            <h3 class="item-name">Chicken Biryani</h3>
            <p class="item-desc">Fragrant rice layered with spiced chicken. Classic.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹349</span>
                <span class="item-rating">⭐ 5.0</span>
            </div>
        </div>

        <div class="menu-item">
            <div class="item-emoji">🔥</div>
            <h3 class="item-name">Spicy Chicken Wings</h3>
            <p class="item-desc">Crispy wings in hot sauce. Guilty pleasure approved.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹299</span>
                <span class="item-rating">⭐ 4.6</span>
            </div>
        </div>

        <div class="menu-item">
            <span class="menu-badge badge-new">✨ New</span>
            <div class="item-emoji">🐟</div>
            <h3 class="item-name">Grilled Fish</h3>
            <p class="item-desc">Light grilled fish with fresh salad. Omega-3 rich.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹399</span>
                <span class="item-rating">⭐ 4.8</span>
            </div>
        </div>

        <div class="menu-item">
            <span class="menu-badge badge-popular">🔥 Popular</span>
            <div class="item-emoji">🍲</div>
            <h3 class="item-name">Butter Chicken</h3>
            <p class="item-desc">Creamy tomato curry with soft naan. Ultimate comfort.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹379</span>
                <span class="item-rating">⭐ 4.9</span>
            </div>
        </div>

        <div class="menu-item">
            <div class="item-emoji">🍔</div>
            <h3 class="item-name">Chicken Burger</h3>
            <p class="item-desc">Juicy chicken patty with cheese. Fast food favorite.</p>
            <div class="menu-item-footer">
                <span class="item-price">₹249</span>
                <span class="item-rating">⭐ 4.5</span>
            </div>
        </div>

    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <h2>Can't Decide? Let Us Help! 🤔</h2>
    <p>Get a personalized food recommendation in seconds</p>
    <a href="preferences.php" class="btn">Get Recommendation 🎯</a>
</section>

<?php include 'includes/footer.php'; ?>
