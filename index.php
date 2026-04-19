<?php
    $pageTitle = "Home - Foodie | Your Food Recommendation Partner";
    include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <span class="tagline">✨ Your Personal Food Guide</span>
        <h1>Welcome to <span class="highlight">Foodie</span> 🍽️</h1>
        <p>
            Hungry but confused? Let us help you decide! Tell us your mood and cravings,
            and we'll recommend the perfect meal just for you — in just a few clicks.
        </p>
        <div class="button-row">
            <a href="preferences.php" class="btn">Get My Recommendation 🎯</a>
            <a href="menu.php" class="btn btn-outline">Browse Menu 📖</a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats">
    <div class="stat-card">
        <span class="stat-number">12+</span>
        <span class="stat-label">Delicious Dishes</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">5000+</span>
        <span class="stat-label">Happy Foodies</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">4.9★</span>
        <span class="stat-label">Average Rating</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">24/7</span>
        <span class="stat-label">Always Available</span>
    </div>
</section>

<!-- Features Section -->
<section>
    <h2 class="section-title">Why Choose Foodie?</h2>
    <p class="section-subtitle">Everything you need to find your perfect meal</p>

    <div class="features">
        <div class="feature-card">
            <div class="icon">🥗</div>
            <h3>Healthy Options</h3>
            <p>Discover nutritious meals packed with flavor and goodness.</p>
        </div>
        <div class="feature-card">
            <div class="icon">🌶️</div>
            <h3>Spicy or Mild</h3>
            <p>Choose your flavor intensity based on today's mood.</p>
        </div>
        <div class="feature-card">
            <div class="icon">🍕</div>
            <h3>Comfort Foods</h3>
            <p>Treat yourself with delicious comfort food picks.</p>
        </div>
        <div class="feature-card">
            <div class="icon">⚡</div>
            <h3>Instant Results</h3>
            <p>Get your personalized suggestion in seconds.</p>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works">
    <h2 class="section-title">How It Works</h2>
    <p class="section-subtitle">Get your food recommendation in 3 simple steps</p>

    <div class="steps">
        <div class="step">
            <div class="step-number">1</div>
            <h3>Answer Questions</h3>
            <p>Tell us about your food preferences and current mood.</p>
        </div>
        <div class="step">
            <div class="step-number">2</div>
            <h3>Let Us Think</h3>
            <p>Our smart system matches your choices with perfect dishes.</p>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <h3>Enjoy Your Meal</h3>
            <p>Get a personalized recommendation and enjoy your food!</p>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <h2 class="section-title">What Our Foodies Say</h2>
    <p class="section-subtitle">Real reviews from our happy community</p>

    <div class="testimonial-grid">
        <div class="testimonial-card">
            <p class="testimonial-text">
                Foodie helped me discover amazing dishes I'd never heard of! The recommendations are always spot on. Love it!
            </p>
            <div class="testimonial-author">
                <div class="author-avatar">P</div>
                <div class="author-info">
                    <h4>Priya Sharma</h4>
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                </div>
            </div>
        </div>

        <div class="testimonial-card">
            <p class="testimonial-text">
                Whenever I can't decide what to eat, I open Foodie. It's like having a personal food buddy who always knows!
            </p>
            <div class="testimonial-author">
                <div class="author-avatar">R</div>
                <div class="author-info">
                    <h4>Rahul Verma</h4>
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                </div>
            </div>
        </div>

        <div class="testimonial-card">
            <p class="testimonial-text">
                Super easy to use and the suggestions are fantastic. Found my new favorite comfort food thanks to Foodie!
            </p>
            <div class="testimonial-author">
                <div class="author-avatar">A</div>
                <div class="author-info">
                    <h4>Ananya Patel</h4>
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <h2>Ready to Discover Your Perfect Meal? 🍴</h2>
    <p>Join thousands of foodies who found their dream dish with us!</p>
    <a href="preferences.php" class="btn">Start Now — It's Free! 🚀</a>
</section>

<?php include 'includes/footer.php'; ?>
