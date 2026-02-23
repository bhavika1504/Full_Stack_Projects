<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiffins by Naari | Authentic Home-Cooked Meals</title>
    <link rel="stylesheet" href="css/global.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero-section {
            min-height: 80vh;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('css/Tiffin-Alley-Slider.jpeg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 100px 20px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 15vh;
            background: linear-gradient(to top, var(--bg-light), transparent);
        }

        .hero-title {
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            letter-spacing: -2px;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            max-width: 800px;
            margin: 0 auto 2.5rem;
            opacity: 0.9;
            font-weight: 400;
        }

        .section-padding {
            padding: 100px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .section-header h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .feature-card {
            background: var(--white);
            padding: 3rem 2rem;
            border-radius: 24px;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.03);
            position: relative;
            z-index: 1;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 24px;
            background: var(--primary-gradient);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.5s ease;
        }

        .feature-card:hover {
            transform: translateY(-15px);
            color: white;
            border-color: transparent;
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card:hover .feature-icon,
        .feature-card:hover .text-muted {
            color: white !important;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 2rem;
            background: var(--primary-light);
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            margin-inline: auto;
            transition: inherit;
        }

        .testimonial-card {
            background: var(--white);
            padding: 3rem;
            border-radius: 30px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
            margin: 1rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .testimonial-card:hover {
            transform: scale(1.02);
        }

        .cta-section {
            background: var(--secondary-color);
            border-radius: 40px;
            padding: 80px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 100px;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: var(--primary-color);
            filter: blur(150px);
            opacity: 0.2;
        }

        @media (max-width: 768px) {
            .section-padding {
                padding: 60px 0;
            }

            .cta-section {
                padding: 40px 20px;
                border-radius: 20px;
            }
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <main>
        <section class="hero-section hero-glow">
            <div class="container animate-fade">
                <h1 class="hero-title">Taste Home & <br><span class="text-gradient">Empowerment</span></h1>
                <p class="hero-subtitle">Authentic, hygienic, and wholesome meals crafted by expert home chefs (Naaris),
                    delivered straight to your doorstep.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="menu_new.php" class="btn-naari btn-primary btn-lg">Discover Menu</a>
                    <a href="registration.php" class="btn-naari btn-secondary btn-lg">Join Us Now</a>
                </div>
            </div>
        </section>

        <section class="section-padding" style="background: var(--bg-light);">
            <div class="container">
                <div class="section-header">
                    <h2>Why Choose Us?</h2>
                    <p class="text-muted mt-3">Quality meals, timely delivery, and a cause worth supporting.</p>
                </div>
                <div class="row g-5">
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-leaf"></i></div>
                            <h3>Fresh Ingredients</h3>
                            <p class="text-muted">Directly sourced high-quality ingredients daily to ensure wholesome
                                nutrition.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-box-open"></i></div>
                            <h3>Hygienic Packaging</h3>
                            <p class="text-muted">BPA-free, microwave-friendly, and eco-conscious containers for safety.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-utensils"></i></div>
                            <h3>Expert Naaris</h3>
                            <p class="text-muted">Meals crafted with love and tradition, under expert dietary guidance.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div>
                            <h3>City-Wide Delivery</h3>
                            <p class="text-muted">Expanding fast to bring home-cooked flavors to every corner.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                            <h3>Flexible Plans</h3>
                            <p class="text-muted">Easy subscription models and one-click cancellations for your
                                convenience.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-heart"></i></div>
                            <h3>Empowering Lives</h3>
                            <p class="text-muted">Every meal you order helps empower a woman and her family.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container">
                <div class="section-header reveal-up">
                    <h2>What Our Customers Say</h2>
                </div>
                <div class="row">
                    <div class="col-md-4 reveal-left">
                        <div class="testimonial-card">
                            <p class="fst-italic">"Brilliantly conceived. Provides that 'ghar jaisa khana' which is so
                                hard to find in cities. Truly wholesome."</p>
                            <div class="d-flex align-items-center gap-3 mt-4">
                                <i class="fas fa-user-circle fa-3x text-gradient"></i>
                                <div>
                                    <h6 class="mb-0">Dr. Vihaan Talreja</h6>
                                    <small class="text-muted">Cardiologist</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 reveal-up">
                        <div class="testimonial-card">
                            <p class="fst-italic">"The customized meals are healthy, hygienic, and absolutely delicious!
                                It's my go-to for healthy lunch."</p>
                            <div class="d-flex align-items-center gap-3 mt-4">
                                <i class="fas fa-user-circle fa-3x text-gradient"></i>
                                <div>
                                    <h6 class="mb-0">Hina Khan</h6>
                                    <small class="text-muted">TV Actress</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 reveal-right">
                        <div class="testimonial-card">
                            <p class="fst-italic">"Simple, non-greasy, and consistently tasty. Perfect for professionals
                                with busy schedules."</p>
                            <div class="d-flex align-items-center gap-3 mt-4">
                                <i class="fas fa-user-circle fa-3x text-gradient"></i>
                                <div>
                                    <h6 class="mb-0">Karishma Malhotra</h6>
                                    <small class="text-muted">HR Manager</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container reveal-up">
            <div class="cta-section text-center">
                <h2 class="text-white">Ready to Taste Home?</h2>
                <p class="lead mb-5 opacity-75">Join thousands of happy customers and support local home chefs today.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="registration.php" class="btn-naari btn-primary btn-lg">Get Started Now</a>
                    <a href="menu_new.php" class="btn-naari btn-outline btn-lg"
                        style="color: white; border-color: rgba(255,255,255,0.3);">View Menu</a>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Intersection Observer for Reveal Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right').forEach(el => {
            observer.observe(el);
        });
    </script>

    <footer class="footer-main">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h2 class="text-white mb-4">Tiffins by Naari</h2>
                    <p>Empowering women through culinary excellence. We deliver more than just food; we deliver love and
                        health.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="action-icon text-white"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="action-icon text-white"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="action-icon text-white"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h4 class="footer-heading">Quick Links</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="menu_new.php" class="text-decoration-none text-muted">View Menu</a>
                        </li>
                        <li class="mb-2"><a href="index.php" class="text-decoration-none text-muted">Our Story</a></li>
                        <li><a href="subscription_new.php" class="text-decoration-none text-muted">Subscriptions</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h4 class="footer-heading">Contact Info</h4>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@tiffinsbynari.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +91 9979041284</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> Ahmedabad, India</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h4 class="footer-heading">Newsletter</h4>
                    <p class="text-muted">Stay updated with our latest menus and offers.</p>
                    <div class="input-group mt-3">
                        <input type="email" class="form-control" placeholder="Your Email">
                        <button class="btn btn-naari btn-primary py-0" type="button">Sub</button>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center text-muted">
                <p class="small">&copy; 2024 Tiffins by Naari. Crafted with ❤️ for health & empowerment.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>