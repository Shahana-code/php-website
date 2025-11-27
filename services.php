<?php
$page_title = "Services";
$current_page = "services";
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8" data-aos="fade-up">
                <h1 class="display-3 fw-bold mb-4">Our <span class="gradient-text">Services</span></h1>
                <p class="lead">Comprehensive solutions tailored to your unique needs</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-5">
    <div class="container py-5">
        <div class="row g-4">
            <?php
            $services = [
                [
                    'icon' => 'bi-code-slash',
                    'title' => 'Web Development',
                    'description' => 'Custom websites and web applications built with the latest technologies for optimal performance and user experience.',
                    'features' => ['Responsive Design', 'Modern Frameworks', 'SEO Optimized', 'Fast Loading'],
                    'color' => '#6366f1'
                ],
                [
                    'icon' => 'bi-phone',
                    'title' => 'Mobile Apps',
                    'description' => 'Native and cross-platform mobile applications that deliver seamless experiences on iOS and Android devices.',
                    'features' => ['iOS & Android', 'Cross-Platform', 'User-Friendly', 'High Performance'],
                    'color' => '#8b5cf6'
                ],
                [
                    'icon' => 'bi-palette',
                    'title' => 'UI/UX Design',
                    'description' => 'Beautiful, intuitive interfaces designed to engage users and drive conversions with modern design principles.',
                    'features' => ['User Research', 'Wireframing', 'Prototyping', 'Visual Design'],
                    'color' => '#ec4899'
                ],
                [
                    'icon' => 'bi-cloud',
                    'title' => 'Cloud Solutions',
                    'description' => 'Scalable cloud infrastructure and services to power your applications with reliability and security.',
                    'features' => ['AWS & Azure', 'Scalable', 'Secure', 'Cost-Effective'],
                    'color' => '#06b6d4'
                ],
                [
                    'icon' => 'bi-cart',
                    'title' => 'E-Commerce',
                    'description' => 'Complete e-commerce solutions with payment integration, inventory management, and analytics.',
                    'features' => ['Payment Gateway', 'Inventory System', 'Analytics', 'Marketing Tools'],
                    'color' => '#10b981'
                ],
                [
                    'icon' => 'bi-graph-up',
                    'title' => 'Digital Marketing',
                    'description' => 'Strategic digital marketing campaigns to increase your online visibility and drive business growth.',
                    'features' => ['SEO & SEM', 'Social Media', 'Content Marketing', 'Analytics'],
                    'color' => '#f59e0b'
                ]
            ];
            
            foreach ($services as $index => $service):
            ?>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="service-card">
                    <div class="service-icon" style="background: linear-gradient(135deg, <?php echo $service['color']; ?>, <?php echo $service['color']; ?>99);">
                        <i class="bi <?php echo $service['icon']; ?>"></i>
                    </div>
                    <h3 class="h3 mb-3"><?php echo $service['title']; ?></h3>
                    <p class="text-muted mb-4"><?php echo $service['description']; ?></p>
                    <ul class="service-features">
                        <?php foreach ($service['features'] as $feature): ?>
                        <li><i class="bi bi-check-circle-fill me-2"></i><?php echo $feature; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="contact.php" class="btn btn-outline-primary mt-3">
                        Learn More <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="process-section py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4 fw-bold mb-3">Our Process</h2>
            <p class="lead text-muted">How we bring your vision to life</p>
        </div>
        
        <div class="row g-4">
            <?php
            $process = [
                ['step' => '01', 'title' => 'Discovery', 'description' => 'We start by understanding your goals, challenges, and vision.'],
                ['step' => '02', 'title' => 'Planning', 'description' => 'Creating a detailed roadmap and strategy for your project.'],
                ['step' => '03', 'title' => 'Design', 'description' => 'Crafting beautiful, user-centric designs that align with your brand.'],
                ['step' => '04', 'title' => 'Development', 'description' => 'Building your solution with clean code and best practices.'],
                ['step' => '05', 'title' => 'Testing', 'description' => 'Rigorous testing to ensure quality and performance.'],
                ['step' => '06', 'title' => 'Launch', 'description' => 'Deploying your project and providing ongoing support.']
            ];
            
            foreach ($process as $index => $step):
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="process-card">
                    <div class="process-number"><?php echo $step['step']; ?></div>
                    <h4 class="mb-3"><?php echo $step['title']; ?></h4>
                    <p class="text-muted mb-0"><?php echo $step['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
