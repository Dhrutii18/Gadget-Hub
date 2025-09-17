<!-- Footer -->
<footer class="footer-section">
    <!-- Contact Map Grid -->
    <!--//contact map grid ends here-->

    <div class="container py-5">
        <div class="row">
            <!-- About -->
            <div class="col-md-3">
                <div class="logo">
                    <i class="fas fa-robot"></i>
                    <h1>Gadget Hub</h1>
                </div>
                <p class="text-white-50">Your one-stop destination for the latest and greatest in technology and electronics.</p>
                <div class="social-links">
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3">
                <h3 class="text-white mb-3">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="vproduct.php"><i class="fas fa-chevron-right"></i> Products</a></li>
                    <li><a href="vrent.php"><i class="fas fa-chevron-right"></i> Rent</a></li>
                    <li><a href="vfeeback.php"><i class="fas fa-chevron-right"></i> Feedback</a></li>
                    <li><a href="blog.php"><i class="fas fa-chevron-right"></i> Blog</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="col-md-3">
                <h3 class="text-white mb-3">Customer Service</h3>
                <ul class="footer-links">
                    <li><a href="account.php"><i class="fas fa-chevron-right"></i> My Account</a></li>
                    <li><a href="tracking.php"><i class="fas fa-chevron-right"></i> Order Tracking</a></li>
                    <li><a href="wishlist.php"><i class="fas fa-chevron-right"></i> Wishlist</a></li>
                    <li><a href="returns.php"><i class="fas fa-chevron-right"></i> Returns</a></li>
                    <li><a href="faq.php"><i class="fas fa-chevron-right"></i> FAQs</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-3">
                <h3 class="text-white mb-3">Contact Us</h3>
                <p><i class="fas fa-map-marker-alt me-2"></i> 123 Tech Street, Silicon Valley, CA 94025</p>
                <p><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</p>
                <p><i class="fas fa-envelope me-2"></i> <a href="mailto:info@gadgethub.com" style="color: var(--text-primary);">info@gadgethub.com</a></p>
            </div>
        </div>

        <hr class="border-light my-4">

        <!-- Bottom Footer -->
        <div class="text-center text-white-50">
            <p class="mb-1">&copy; <?php echo date('Y'); ?> Gadget Hub. All Rights Reserved.</p>
            <p>Developed by <a href="developer.php" class="text-decoration-none" style="color: var(--accent);">Dhruti</a></p>
        </div>
    </div>

    <!-- Back to top button -->
    <button id="backToTop" class="btn btn-primary rounded-circle shadow">
        <i class="fas fa-chevron-up"></i>
    </button>
</footer>

<style>
    /* Footer Styles */
    .footer-section {
        background-color: var(--secondary);
        color: var(--text-primary);
        position: relative;
        padding-top: 2rem;
    }

    .contact-map {
        background-color: var(--card-bg);
        padding: 4rem 5%;
        margin-bottom: 2rem;
    }

    .contact-form .form-control {
        background-color: var(--primary);
        border: 1px solid var(--text-secondary);
        color: var(--text-primary);
        padding: 0.8rem 1rem;
    }

    .contact-form .form-control:focus {
        background-color: var(--primary);
        color: var(--text-primary);
        border-color: var(--accent);
        box-shadow: 0 0 0 0.25rem rgba(100, 255, 218, 0.25);
    }

    .contact-form .btn-primary {
        background-color: var(--accent);
        color: var(--primary);
        padding: 0.8rem 2rem;
        border: none;
    }

    .contact-form .btn-primary:hover {
        background-color: transparent;
        color: var(--accent);
        outline: 2px solid var(--accent);
    }

    .map-container {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        height: 100%;
    }

    .footer-links {
        list-style: none;
        padding-left: 0;
    }

    .footer-links li {
        margin-bottom: 0.8rem;
    }

    .footer-links a {
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: var(--accent);
        transform: translateX(5px);
    }

    .footer-links i {
        color: var(--accent);
        font-size: 0.8rem;
        width: 20px;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .social-links a {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--card-bg);
        color: var(--text-primary);
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        background-color: var(--accent);
        color: var(--primary);
        transform: translateY(-5px);
    }

    /* Back to top button */
    #backToTop {
        position: fixed;
        bottom: 30px;
        right: 30px;
        display: none;
        z-index: 999;
        width: 50px;
        height: 50px;
        background-color: var(--accent);
        color: var(--primary);
        border: none;
        transition: all 0.3s ease;
    }

    #backToTop:hover {
        background-color: var(--text-primary);
        color: var(--accent);
        transform: translateY(-5px);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .contact-map .row > div {
            margin-bottom: 2rem;
        }
        
        .footer-section .col-md-3 {
            margin-bottom: 2rem;
        }
    }
</style>


<script>
    // Back to top button
    const backToTopButton = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'flex';
            backToTopButton.style.justifyContent = 'center';
            backToTopButton.style.alignItems = 'center';
        } else {
            backToTopButton.style.display = 'none';
        }
    });
    
    backToTopButton.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Add smooth scrolling to all links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
</script>