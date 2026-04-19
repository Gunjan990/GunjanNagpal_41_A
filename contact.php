<?php
    $pageTitle = "Contact Us - Foodie";
    include 'includes/header.php';

    // Handle form submission
    $formSubmitted = false;
    $userName = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
        $userName = htmlspecialchars($_POST['name']);
        $formSubmitted = true;
    }
?>

<h1>Get in <span class="highlight">Touch</span> 📬</h1>
<p class="section-subtitle">We'd love to hear from you! Drop us a message.</p>

<div class="contact-wrapper">

    <!-- Contact Info Card -->
    <div class="contact-card">
        <h2>📞 Reach Out to Us</h2>
        <p style="color: var(--text-muted);">Feel free to contact us through any of these channels:</p>

        <div class="contact-info">

            <div class="contact-item">
                <span class="icon">📧</span>
                <div>
                    <strong>Email</strong>
                    <p>hello@foodie.com</p>
                </div>
            </div>

            <div class="contact-item">
                <span class="icon">📞</span>
                <div>
                    <strong>Phone</strong>
                    <p>+91 98765 43210</p>
                </div>
            </div>

            <div class="contact-item">
                <span class="icon">📍</span>
                <div>
                    <strong>Address</strong>
                    <p>123 Foodie Street, Pune, MH</p>
                </div>
            </div>

            <div class="contact-item">
                <span class="icon">🕐</span>
                <div>
                    <strong>Working Hours</strong>
                    <p>Mon - Sun: 9 AM - 11 PM</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Contact Form Card -->
    <div class="contact-card">
        <h2>✉️ Send a Message</h2>

        <?php if ($formSubmitted): ?>
            <div class="success-message">
                ✅ Thank you, <?php echo $userName; ?>! Your message has been sent. We'll reply soon! 🎉
            </div>
        <?php endif; ?>

        <form action="contact.php" method="POST">
            <div class="form-group">
                <label for="name">👤 Your Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label for="email">📧 Email Address</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
                <label for="message">💬 Your Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Tell us what's on your mind..." required></textarea>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn">Send Message 🚀</button>
            </div>
        </form>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
