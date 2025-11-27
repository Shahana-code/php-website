<?php
$page_title = "About Us";
$current_page = "about";
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8" data-aos="fade-up">
                <h1 class="display-3 fw-bold mb-4">About <span class="gradient-text">Us</span></h1>
                <p class="lead">Learn more about our mission, vision, and the team behind our success.</p>
            </div>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="py-5">
    <div class="container py-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <div class="about-image-card">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="display-5 fw-bold mb-4">Our Story</h2>
                <p class="lead mb-4">
                    We started with a simple mission: to create exceptional digital experiences 
                    that make a difference.
                </p>
                <p class="text-muted mb-4">
                    Since our inception, we've been dedicated to pushing the boundaries of what's 
                    possible in web development. Our team of passionate professionals works tirelessly 
                    to deliver innovative solutions that exceed expectations.
                </p>
                <p class="text-muted">
                    Today, we're proud to serve thousands of clients worldwide, helping them achieve 
                    their digital goals with cutting-edge technology and creative excellence.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="values-section py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4 fw-bold mb-3">Our Core Values</h2>
            <p class="lead text-muted">The principles that guide everything we do</p>
        </div>
        
        <div class="row g-4">
            <?php
            $values = [
                [
                    'icon' => 'bi-heart',
                    'title' => 'Passion',
                    'description' => 'We love what we do and it shows in every project we deliver.',
                    'color' => '#ef4444'
                ],
                [
                    'icon' => 'bi-lightbulb',
                    'title' => 'Innovation',
                    'description' => 'Constantly exploring new technologies and creative solutions.',
                    'color' => '#f59e0b'
                ],
                [
                    'icon' => 'bi-award',
                    'title' => 'Excellence',
                    'description' => 'Committed to delivering the highest quality in everything we create.',
                    'color' => '#8b5cf6'
                ],
                [
                    'icon' => 'bi-people',
                    'title' => 'Collaboration',
                    'description' => 'Working together with our clients to achieve shared success.',
                    'color' => '#06b6d4'
                ]
            ];
            
            foreach ($values as $index => $value):
            ?>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="value-card">
                    <div class="value-icon" style="color: <?php echo $value['color']; ?>;">
                        <i class="bi <?php echo $value['icon']; ?>"></i>
                    </div>
                    <h3 class="h4 mb-3"><?php echo $value['title']; ?></h3>
                    <p class="text-muted mb-0"><?php echo $value['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4 fw-bold mb-3">Meet Our Team</h2>
            <p class="lead text-muted">The talented people behind our success</p>
        </div>
        
        <div class="row g-4">
            <?php
            $team = [
                ['name' => 'Sarah Johnson', 'role' => 'CEO & Founder', 'image' => 'bi-person-circle'],
                ['name' => 'Michael Chen', 'role' => 'Lead Developer', 'image' => 'bi-person-circle'],
                ['name' => 'Emily Rodriguez', 'role' => 'Design Director', 'image' => 'bi-person-circle'],
                ['name' => 'David Kim', 'role' => 'Marketing Head', 'image' => 'bi-person-circle']
            ];
            
            foreach ($team as $index => $member):
            ?>
            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="team-card">
                    <div class="team-image">
                        <i class="bi <?php echo $member['image']; ?>"></i>
                    </div>
                    <h4 class="mb-1"><?php echo $member['name']; ?></h4>
                    <p class="text-muted mb-3"><?php echo $member['role']; ?></p>
                    <div class="team-social">
                        <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
