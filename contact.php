<?php
require_once 'config.php';

$success_msg = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $c_name = sanitize($_POST['name'] ?? '');
    $c_email = sanitize($_POST['email'] ?? '');
    $c_subject = sanitize($_POST['subject'] ?? '');
    $c_msg = sanitize($_POST['message'] ?? '');

    if (!empty($c_name) && !empty($c_email) && !empty($c_msg)) {
        $success_msg = true;
    }
}

$page_title = "Contact Us | Royal Event Management";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-glass border-gold text-gold px-3 py-2 rounded-pill mb-2">Global HQ & Inquiries</span>
            <h1 class="display-4 fw-bold text-white mb-2">Get in Touch with <span class="text-gradient-gold">Royal Event</span></h1>
            <p class="text-muted mx-auto" style="max-width: 600px;">Have questions about corporate event hosting, VIP delegate passes, or sponsorship opportunities?</p>
        </div>

        <?php if ($success_msg): ?>
        <div class="alert alert-success bg-glass border-success text-white mb-4 text-center">
            <i class="fas fa-check-circle me-2 text-gold"></i> Thank you! Your message has been transmitted to our corporate support concierge. We will respond within 24 hours.
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Contact Info Cards -->
            <div class="col-lg-4">
                <div class="bg-glass p-4 border-gold mb-4 rounded-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-map-marker-alt fa-2x text-gold me-3"></i>
                        <div>
                            <h5 class="text-white mb-0">Corporate Headquarters</h5>
                            <span class="text-muted small">Royal Event Towers, 100 Grand Avenue, City Center, NY</span>
                        </div>
                    </div>
                </div>

                <div class="bg-glass p-4 border-gold mb-4 rounded-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-phone-alt fa-2x text-gold me-3"></i>
                        <div>
                            <h5 class="text-white mb-0">Direct Concierge</h5>
                            <span class="text-muted small">+1 (800) 555-ROYAL / +1 555-019-8000</span>
                        </div>
                    </div>
                </div>

                <div class="bg-glass p-4 border-gold mb-4 rounded-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-envelope fa-2x text-gold me-3"></i>
                        <div>
                            <h5 class="text-white mb-0">Email Communication</h5>
                            <span class="text-muted small">concierge@royalevent.com / support@royalevent.com</span>
                        </div>
                    </div>
                </div>

                <!-- Social Icons -->
                <div class="bg-glass p-4 border-gold text-center rounded-4">
                    <h5 class="text-gold mb-3">Follow Royal Event</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="btn btn-outline-gold p-2 rounded-circle text-center" style="width:42px; height:42px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-gold p-2 rounded-circle text-center" style="width:42px; height:42px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-gold p-2 rounded-circle text-center" style="width:42px; height:42px;"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-outline-gold p-2 rounded-circle text-center" style="width:42px; height:42px;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <form action="contact.php" method="POST" class="bg-glass p-4 p-md-5 border-gold rounded-4">
                    <h3 class="h4 text-white mb-4"><i class="fas fa-paper-plane text-gold me-2"></i> Send Inquiry Message</h3>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Your Name *</label>
                            <input type="text" name="name" id="name" class="form-control form-control-royal" required placeholder="e.g. John Doe">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control form-control-royal" required placeholder="name@domain.com">
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" name="subject" id="subject" class="form-control form-control-royal" placeholder="e.g. Sponsorship Inquiry / Registration Help">
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">Message *</label>
                            <textarea name="message" id="message" rows="5" class="form-control form-control-royal" required placeholder="Write your detailed message here..."></textarea>
                        </div>
                        <div class="col-12 pt-3">
                            <button type="submit" class="btn btn-gold btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i> Transmit Message
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Embedded Google Map -->
                <div class="mt-4 rounded-4 overflow-hidden border-gold shadow">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.2177073100236!2d-73.98542822341908!3d40.75549203484214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c2590059b8fb9d%3A0x868b3509176378e!2sTimes%20Square!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
