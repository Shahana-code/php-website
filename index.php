<?php
$page_title = "Home";
$current_page = "home";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-3 fw-bold mb-4">
                    Welcome to <span class="gradient-text">Modern Web</span>
                </h1>
                <p class="lead mb-4">
                    Experience the future of web design with our cutting-edge platform. 
                    Built with the latest technologies to deliver exceptional performance.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="about.php" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-rocket-takeoff me-2"></i>Get Started
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-envelope me-2"></i>Contact Us
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-image-wrapper">
                    <div class="floating-card">
                        <i class="bi bi-code-slash"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-gradient"></div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4 fw-bold mb-3">Amazing Features</h2>
            <p class="lead text-muted">Discover what makes us stand out from the crowd</p>
        </div>
        
        <div class="row g-4">
            <?php
            $features = [
                [
                    'icon' => 'bi-lightning-charge',
                    'title' => 'Lightning Fast',
                    'description' => 'Optimized for speed and performance with cutting-edge technologies.',
                    'color' => '#6366f1'
                ],
                [
                    'icon' => 'bi-shield-check',
                    'title' => 'Secure & Safe',
                    'description' => 'Enterprise-grade security to protect your data and privacy.',
                    'color' => '#8b5cf6'
                ],
                [
                    'icon' => 'bi-phone',
                    'title' => 'Fully Responsive',
                    'description' => 'Perfect experience across all devices and screen sizes.',
                    'color' => '#ec4899'
                ],
                [
                    'icon' => 'bi-palette',
                    'title' => 'Beautiful Design',
                    'description' => 'Stunning visuals with modern aesthetics and smooth animations.',
                    'color' => '#f59e0b'
                ],
                [
                    'icon' => 'bi-graph-up',
                    'title' => 'Analytics',
                    'description' => 'Powerful insights and analytics to track your progress.',
                    'color' => '#10b981'
                ],
                [
                    'icon' => 'bi-headset',
                    'title' => '24/7 Support',
                    'description' => 'Round-the-clock support to help you whenever you need it.',
                    'color' => '#06b6d4'
                ]
            ];
            
            foreach ($features as $index => $feature):
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, <?php echo $feature['color']; ?>, <?php echo $feature['color']; ?>99);">
                        <i class="bi <?php echo $feature['icon']; ?>"></i>
                    </div>
                    <h3 class="h4 mb-3"><?php echo $feature['title']; ?></h3>
                    <p class="text-muted"><?php echo $feature['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5">
    <div class="container py-5">
        <div class="row g-4 text-center">
            <?php
            $stats = [
                ['number' => '10K+', 'label' => 'Happy Clients', 'icon' => 'bi-people'],
                ['number' => '50K+', 'label' => 'Projects Done', 'icon' => 'bi-briefcase'],
                ['number' => '99%', 'label' => 'Satisfaction', 'icon' => 'bi-star'],
                ['number' => '24/7', 'label' => 'Support', 'icon' => 'bi-headset']
            ];
            
            foreach ($stats as $index => $stat):
            ?>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="stat-card">
                    <i class="bi <?php echo $stat['icon']; ?> stat-icon"></i>
                    <h3 class="display-4 fw-bold gradient-text mb-2"><?php echo $stat['number']; ?></h3>
                    <p class="text-muted mb-0"><?php echo $stat['label']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container py-5">
        <div class="cta-card" data-aos="zoom-in">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-3">Ready to Get Started?</h2>
                    <p class="lead mb-0">Join thousands of satisfied customers and transform your business today.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="contact.php" class="btn btn-light btn-lg px-5">
                        <i class="bi bi-arrow-right-circle me-2"></i>Start Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
