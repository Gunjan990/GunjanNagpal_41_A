<?php
    $pageTitle = "Get Your Recommendation - Foodie";
    include 'includes/header.php';
?>

<h1>Tell Us Your <span class="highlight">Preferences</span> 🎯</h1>
<p class="section-subtitle">Answer these 3 quick questions and we'll find your perfect meal!</p>

<!-- Preferences Form -->
<div class="form-card">
    <form action="result.php" method="POST">

        <!-- Question 1: Veg / Non-Veg -->
        <div class="form-group">
            <label>🍽️ What type of food do you prefer?</label>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" id="veg" name="food_type" value="veg" required>
                    <label for="veg">🥦 Veg</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="nonveg" name="food_type" value="nonveg">
                    <label for="nonveg">🍗 Non-Veg</label>
                </div>
            </div>
        </div>

        <!-- Question 2: Spicy / Mild -->
        <div class="form-group">
            <label>🌡️ How spicy do you want it?</label>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" id="spicy" name="spice_level" value="spicy" required>
                    <label for="spicy">🌶️ Spicy</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="mild" name="spice_level" value="mild">
                    <label for="mild">🌿 Mild</label>
                </div>
            </div>
        </div>

        <!-- Question 3: Mood -->
        <div class="form-group">
            <label>😋 What's your mood today?</label>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" id="healthy" name="mood" value="healthy" required>
                    <label for="healthy">💪 Healthy</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="comfort" name="mood" value="comfort">
                    <label for="comfort">🤗 Comfort</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="junk" name="mood" value="junk">
                    <label for="junk">🍔 Junk</label>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div style="text-align: center; margin-top: 35px;">
            <button type="submit" class="btn">Find My Perfect Meal 🎉</button>
        </div>

        <p style="text-align: center; margin-top: 20px; color: var(--text-muted); font-size: 0.9rem;">
            ✨ Your preferences are 100% private — we don't store anything!
        </p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
