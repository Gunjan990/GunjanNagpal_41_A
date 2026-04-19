<?php
    $pageTitle = "Your Recommendation - Foodie";
    include 'includes/header.php';

    // Default values
    $foodName = "";
    $foodEmoji = "";
    $foodDesc = "";
    $foodPrice = "";
    $foodRating = "";
    $foodType = "";
    $spiceLevel = "";
    $mood = "";

    // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Get form inputs using $_POST
        $foodType = $_POST['food_type'];
        $spiceLevel = $_POST['spice_level'];
        $mood = $_POST['mood'];

        // ===== RECOMMENDATION LOGIC =====

        // VEG + SPICY
        if ($foodType == "veg" && $spiceLevel == "spicy" && $mood == "healthy") {
            $foodName = "Paneer Tikka with Mint Chutney";
            $foodEmoji = "🧆";
            $foodDesc = "Grilled paneer cubes marinated in spicy yogurt, served with fresh mint chutney. High in protein and full of flavor!";
            $foodPrice = "₹249";
            $foodRating = "⭐⭐⭐⭐⭐ (4.8)";
        }
        else if ($foodType == "veg" && $spiceLevel == "spicy" && $mood == "comfort") {
            $foodName = "Spicy Veg Biryani";
            $foodEmoji = "🍛";
            $foodDesc = "Aromatic basmati rice cooked with spicy vegetables and warm Indian spices. Pure comfort in every bite!";
            $foodPrice = "₹279";
            $foodRating = "⭐⭐⭐⭐⭐ (4.9)";
        }
        else if ($foodType == "veg" && $spiceLevel == "spicy" && $mood == "junk") {
            $foodName = "Cheese Chilli Pizza";
            $foodEmoji = "🍕";
            $foodDesc = "Loaded cheese pizza with jalapeños and spicy peppers. Perfect cheat meal when you want something indulgent!";
            $foodPrice = "₹349";
            $foodRating = "⭐⭐⭐⭐☆ (4.6)";
        }
        // VEG + MILD
        else if ($foodType == "veg" && $spiceLevel == "mild" && $mood == "healthy") {
            $foodName = "Vegetable Quinoa Bowl";
            $foodEmoji = "🥗";
            $foodDesc = "Nutritious quinoa topped with fresh veggies, avocado, and a light lemon dressing. Healthy and filling!";
            $foodPrice = "₹299";
            $foodRating = "⭐⭐⭐⭐⭐ (4.7)";
        }
        else if ($foodType == "veg" && $spiceLevel == "mild" && $mood == "comfort") {
            $foodName = "Creamy Pasta Alfredo";
            $foodEmoji = "🍝";
            $foodDesc = "Silky creamy pasta with parmesan cheese and garlic. The ultimate comfort food to cozy up with!";
            $foodPrice = "₹319";
            $foodRating = "⭐⭐⭐⭐⭐ (4.8)";
        }
        else if ($foodType == "veg" && $spiceLevel == "mild" && $mood == "junk") {
            $foodName = "Cheese Garlic Bread";
            $foodEmoji = "🧄";
            $foodDesc = "Crispy bread loaded with melted mozzarella and garlic butter. A cheesy treat you'll love!";
            $foodPrice = "₹189";
            $foodRating = "⭐⭐⭐⭐☆ (4.5)";
        }
        // NON-VEG + SPICY
        else if ($foodType == "nonveg" && $spiceLevel == "spicy" && $mood == "healthy") {
            $foodName = "Grilled Peri Peri Chicken";
            $foodEmoji = "🍗";
            $foodDesc = "Lean grilled chicken marinated in fiery peri peri sauce with a side of salad. Spicy, healthy, and delicious!";
            $foodPrice = "₹329";
            $foodRating = "⭐⭐⭐⭐⭐ (4.9)";
        }
        else if ($foodType == "nonveg" && $spiceLevel == "spicy" && $mood == "comfort") {
            $foodName = "Chicken Biryani";
            $foodEmoji = "🍚";
            $foodDesc = "Fragrant basmati rice layered with tender spiced chicken. A classic comfort dish loved by all!";
            $foodPrice = "₹349";
            $foodRating = "⭐⭐⭐⭐⭐ (5.0)";
        }
        else if ($foodType == "nonveg" && $spiceLevel == "spicy" && $mood == "junk") {
            $foodName = "Spicy Chicken Wings";
            $foodEmoji = "🔥";
            $foodDesc = "Crispy fried chicken wings tossed in a hot & spicy sauce. Perfect for a guilty pleasure snack!";
            $foodPrice = "₹299";
            $foodRating = "⭐⭐⭐⭐☆ (4.6)";
        }
        // NON-VEG + MILD
        else if ($foodType == "nonveg" && $spiceLevel == "mild" && $mood == "healthy") {
            $foodName = "Grilled Fish with Salad";
            $foodEmoji = "🐟";
            $foodDesc = "Lightly seasoned grilled fish served with fresh garden salad. Rich in Omega-3 and super healthy!";
            $foodPrice = "₹399";
            $foodRating = "⭐⭐⭐⭐⭐ (4.8)";
        }
        else if ($foodType == "nonveg" && $spiceLevel == "mild" && $mood == "comfort") {
            $foodName = "Butter Chicken with Naan";
            $foodEmoji = "🍲";
            $foodDesc = "Tender chicken in a rich, creamy tomato-based curry served with soft naan. Classic comfort food!";
            $foodPrice = "₹379";
            $foodRating = "⭐⭐⭐⭐⭐ (4.9)";
        }
        else if ($foodType == "nonveg" && $spiceLevel == "mild" && $mood == "junk") {
            $foodName = "Chicken Cheese Burger";
            $foodEmoji = "🍔";
            $foodDesc = "Juicy chicken patty with melted cheese, lettuce, and mayo in a soft bun. Classic fast food favorite!";
            $foodPrice = "₹249";
            $foodRating = "⭐⭐⭐⭐☆ (4.5)";
        }
        else {
            $foodName = "Chef's Surprise";
            $foodEmoji = "🍽️";
            $foodDesc = "We couldn't find a perfect match, but our chef has something delicious ready for you!";
            $foodPrice = "₹299";
            $foodRating = "⭐⭐⭐⭐⭐ (4.7)";
        }
    }
    else {
        $foodName = "No Preferences Submitted";
        $foodEmoji = "🤔";
        $foodDesc = "Please fill out the preferences form first to get your recommendation!";
    }
?>

<h1>Your Perfect Meal is... <span class="highlight">Ready!</span> 🎉</h1>

<!-- Result Card -->
<div class="result-card">
    <?php if (!empty($foodType)): ?>
    <span class="result-badge">🎯 Perfect Match</span>
    <?php endif; ?>

    <div class="food-emoji"><?php echo $foodEmoji; ?></div>
    <h2 class="food-name"><?php echo $foodName; ?></h2>

    <?php if (!empty($foodRating)): ?>
    <div class="food-rating">
        <span class="stars"><?php echo $foodRating; ?></span>
    </div>
    <?php endif; ?>

    <p class="food-desc"><?php echo $foodDesc; ?></p>

    <?php if (!empty($foodPrice)): ?>
    <div class="food-price"><?php echo $foodPrice; ?></div>
    <?php endif; ?>

    <?php if (!empty($foodType)): ?>
    <!-- Show the user's preferences -->
    <div class="preferences-list">
        <strong>🏷️ Based on your preferences:</strong>
        <span><?php echo ucfirst($foodType == 'nonveg' ? 'Non-Veg' : $foodType); ?></span>
        <span><?php echo ucfirst($spiceLevel); ?></span>
        <span><?php echo ucfirst($mood); ?></span>
    </div>
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="button-row">
        <a href="preferences.php" class="btn">Try Another 🔄</a>
        <a href="menu.php" class="btn btn-secondary">View Full Menu 📖</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
