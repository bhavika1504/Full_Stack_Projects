<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us | Tiffins by Naari</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(233, 30, 99, 0.1), rgba(233, 30, 99, 0.1)), url('css/Tiffin-Alley-Slider.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 80px 20px 40px;
        }

        .join-wrapper {
            width: 100%;
            max-width: 900px;
            animation: fadeIn 1s ease;
        }

        .join-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }

        .logo-box {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            display: inline-flex;
            padding: 15px 30px;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            color: white;
            font-size: 3.5rem;
            font-weight: 800;
            margin: 0;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            letter-spacing: -1px;
            line-height: 1.1;
        }

        .cards-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }

        .select-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 4rem 3rem;
            border-radius: 32px;
            text-align: center;
            text-decoration: none;
            color: var(--secondary-color);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .select-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-gradient);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
        }

        .card-content {
            position: relative;
            z-index: 2;
        }

        .select-card:hover {
            transform: translateY(-20px) scale(1.02);
            box-shadow: 0 30px 60px rgba(233, 30, 99, 0.2);
            border-color: rgba(233, 30, 99, 0.3);
        }

        .select-card:hover .card-icon {
            transform: scale(1.1) rotate(5deg);
            color: var(--primary-color);
        }

        .card-icon {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 2rem;
            display: inline-block;
            transition: transform 0.4s ease;
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }

        .card-desc {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.6;
            margin: 0;
        }

        .join-footer {
            text-align: center;
            margin-top: 4rem;
        }

        .footer-text {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(5px);
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
        }

        .footer-text a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 800;
            margin-left: 5px;
        }

        @media (max-width: 768px) {
            .cards-container {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="join-wrapper">
        <header class="join-header">
            <div class="logo-box">
                <a href="index.php">
                    <img src="images/logo.png" alt="Naari Logo" style="height: 60px;">
                </a>
            </div>
            <h1 class="page-title">How do you want to <br><span class="text-gradient">Join Our Family?</span></h1>
        </header>

        <div class="cards-container">
            <a href="custReg.php" class="select-card reveal-left">
                <div class="card-content">
                    <i class="fas fa-user-heart card-icon"></i>
                    <h3 class="card-title">I'm a Customer</h3>
                    <p class="card-desc">Healthy haven for you. Order wholesome, hygienic, home-cooked meals crafted
                        with love.</p>
                </div>
            </a>

            <a href="service_prov_reg.php" class="select-card reveal-right">
                <div class="card-content">
                    <i class="fas fa-utensils card-icon"></i>
                    <h3 class="card-title">I'm a Naari</h3>
                    <p class="card-desc">Empower your kitchen. Share your culinary magic and start your journey as a
                        service provider.</p>
                </div>
            </a>
        </div>

        <div class="join-footer">
            <div class="footer-text">
                Already part of Naari? <a href="login.php">Sign In</a>
            </div>
        </div>
    </div>

    <script>
        // Intersection Observer for Reveal Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal-left, .reveal-right').forEach(el => observer.observe(el));
    </script>
</body>

</html>