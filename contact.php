<?php
$page_title = "Contact";
$success_message = "";
$error_messages = [];

$name = $email = $subject = $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = isset($_POST['name']) ? trim(htmlspecialchars($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim(htmlspecialchars($_POST['email'])) : '';
    $subject = isset($_POST['subject']) ? trim(htmlspecialchars($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? trim(htmlspecialchars($_POST['message'])) : '';
    
    // Server-side validation
    if (strlen($name) < 2) {
        $error_messages[] = "Name must be at least 2 characters long.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_messages[] = "Please enter a valid email address.";
    }
    if (strlen($subject) < 3) {
        $error_messages[] = "Subject must be at least 3 characters long.";
    }
    if (strlen($message) < 10) {
        $error_messages[] = "Message must be at least 10 characters long.";
    }
    
    if (empty($error_messages)) {
        // Create new message array
        $new_message = [
            'id' => uniqid(),
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
            'created_at' => date("Y-m-d H:i:s")
        ];
        
        $data_dir = 'data';
        $file_path = $data_dir . '/messages.json';
        
        // Create directory if it does not exist
        if (!is_dir($data_dir)) {
            mkdir($data_dir, 0777, true);
        }
        
        // Read existing contents
        $messages = [];
        if (file_exists($file_path)) {
            $json_data = file_get_contents($file_path);
            $messages = json_decode($json_data, true);
            if (!is_array($messages)) {
                $messages = [];
            }
        }
        
        // Append new message
        $messages[] = $new_message;
        
        // Write to file
        if (file_put_contents($file_path, json_encode($messages, JSON_PRETTY_PRINT))) {
            $success_message = "Thank you! Your message has been sent successfully.";
            // Clear variables for form display
            $name = $email = $subject = $message = "";
        } else {
            $error_messages[] = "Failed to submit message due to a server error. Please try again.";
        }
    }
}

include_once 'includes/header.php';
include_once 'includes/navbar.php';
?>

<section class="section" style="padding-top: 130px;">
    <div class="container">
        <div class="section-header scroll-animate">
            <h2>Contact</h2>
            <p>Ada proyek yang ingin dikembangkan atau ingin berdiskusi? Jangan ragu untuk menghubungi saya.</p>
        </div>
        
        <div class="contact-grid">
            <!-- Contact details -->
            <div class="contact-info scroll-animate">
                <h3>Hubungi Saya</h3>
                <p style="margin-bottom: 20px;">Silakan hubungi saya melalui email, telepon, atau profil LinkedIn di bawah ini.</p>
                
                <!-- Email -->
                <a href="mailto:annisafebrianti937@gmail.com" class="contact-info-card">
                    <div class="contact-card-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div class="contact-card-details">
                        <h4>Email</h4>
                        <p>annisafebrianti937@gmail.com</p>
                    </div>
                </a>
                
                <!-- Phone -->
                <a href="tel:0895422390944" class="contact-info-card">
                    <div class="contact-card-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div class="contact-card-details">
                        <h4>Telepon</h4>
                        <p>0895422390944</p>
                    </div>
                </a>
                
                <!-- LinkedIn -->
                <a href="https://linkedin.com/in/annisafebrianti/" target="_blank" class="contact-info-card">
                    <div class="contact-card-icon">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </div>
                    <div class="contact-card-details">
                        <h4>LinkedIn</h4>
                        <p>linkedin.com/in/annisafebrianti</p>
                    </div>
                </a>
            </div>
            
            <!-- Contact form -->
            <div class="contact-form-container scroll-animate">
                <h3>Kirim Pesan</h3>
                <p style="margin-bottom: 30px;">Isi formulir berikut dan saya akan segera membalas pesan Anda.</p>
                
                <!-- Alert Messages -->
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success" id="formAlert">
                        <i class="fa-solid fa-circle-check"></i>
                        <div><?php echo $success_message; ?></div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error_messages)): ?>
                    <div class="alert alert-error" id="formAlert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div>
                            <?php foreach ($error_messages as $err): ?>
                                <?php echo $err; ?><br>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form action="contact.php" method="POST" id="contactForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Nama Anda" value="<?php echo htmlspecialchars($name); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="name@domain.com" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">Subjek</label>
                        <input type="text" name="subject" id="subject" class="form-control" placeholder="Subjek Pesan" value="<?php echo htmlspecialchars($subject); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">Pesan</label>
                        <textarea name="message" id="message" class="form-control" placeholder="Tulis pesan Anda di sini..." required><?php echo htmlspecialchars($message); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Kirim Pesan <i class="fa-solid fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
