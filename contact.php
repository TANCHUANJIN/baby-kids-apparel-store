<?php
include 'header.php';
include 'config.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name == "" || $email == "" || $message == "") {
        $error = "Please fill in all fields.";
    } else {
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

$stmt = $conn->prepare("INSERT INTO contact_messages (user_id, name, email, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $user_id, $name, $email, $message);

        if ($stmt->execute()) {
            $success = "Your message has been sent successfully.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<link rel="stylesheet" href="css/customer_service.css">

<section class="service-page">
    <div class="service-container">
        <h1>Contact Us</h1>
        <p class="intro">Need help? Send us a message and we will get back to you soon.</p>

        <?php if ($success != ""): ?>
            <p class="success-msg"><?php echo $success; ?></p>
        <?php endif; ?>

        <?php if ($error != ""): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="contact-box">
            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" placeholder="Write your message here..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>