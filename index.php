<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateau State Tourism Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e7e34;
            --secondary-color: #8a6d3b;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1000" height="600" viewBox="0 0 1000 600"><rect x="0" y="0" width="1000" height="600" fill="%231e7e34"/><path d="M0,200 Q250,100 500,200 T1000,200 L1000,600 L0,600 Z" fill="%23349e34"/><path d="M0,400 Q250,300 500,400 T1000,400 L1000,600 L0,600 Z" fill="%2348be48"/><circle cx="800" cy="100" r="50" fill="%23ffdd00"/></svg>');
            background-size: cover;
            background-position: center;
            height: 80vh;
            color: white;
            display: flex;
            align-items: center;
        }
        
        .feature-card {
            transition: transform 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
        }
        
        .section-title {
            position: relative;
            margin-bottom: 40px;
            font-weight: 700;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--primary-color);
            margin-top: 15px;
        }
        
        .destination-img {
            height: 250px;
            object-fit: cover;
            background-color: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-size: 16px;
            text-align: center;
            padding: 20px;
            
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
        }
        
        .social-icon {
            font-size: 1.5rem;
            margin-right: 15px;
            color: white;
            transition: color 0.3s;
        }
        
        .social-icon:hover {
            color: var(--primary-color);
        }
        
        .placeholder-img {
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #1e7e34, #8a6d3b);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-mountain me-2"></i>
                Plateau Tourism
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="destinations.php">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="booking.php">Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Sign Up</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-4">Discover Plateau State</h1>
            <p class="lead mb-4">Experience the beauty and culture of Nigeria's home of peace and tourism</p>
            <a href="#" class="btn btn-success btn-lg px-5 py-3">Explore Destinations</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <h2 class="section-title mx-auto">Why Visit Plateau?</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-mountain fa-3x text-success mb-3"></i>
                            <h3 class="card-title">Beautiful Landscapes</h3>
                            <p class="card-text">From rolling hills to stunning rock formations, Plateau State offers some of Nigeria's most spectacular scenery.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-utensils fa-3x text-success mb-3"></i>
                            <h3 class="card-title">Local Cuisine</h3>
                            <p class="card-text">Taste the unique flavors of Plateau with our diverse culinary offerings and fresh agricultural products.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-theater-masks fa-3x text-success mb-3"></i>
                            <h3 class="card-title">Rich Culture</h3>
                            <p class="card-text">Experience the vibrant cultural heritage of over 50 ethnic groups with distinct traditions and festivals.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinations Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <h2 class="section-title mx-auto">Popular Destinations</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="destination-img">
                            <img src="images/Riyom-Rock-2.jpg" alt="Shere Hills" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Shere Hills</h5>
                            <p class="card-text">Enjoy breathtaking views and hiking adventures at one of Plateau's most famous mountain ranges.</p>
                            <a href="#" class="btn btn-outline-success">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="destination-img">
                            <img src="images/Beauty_of_Gods_creation.jpg" alt="Jos Wildlife Park" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Jos Wildlife Park</h5>
                            <p class="card-text">Get up close with diverse wildlife species in one of Nigeria's most conservation-focused parks.</p>
                            <a href="#" class="btn btn-outline-success">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="destination-img">
                            <img src="images/IMG_2274.jpeg" alt="Kura Falls" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Kura Falls</h5>
                            <p class="card-text">Marvel at the stunning waterfalls and enjoy the serene natural surroundings of this hidden gem.</p>
                            <a href="#" class="btn btn-outline-success">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="#" class="btn btn-success btn-lg">View All Destinations</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <h2 class="section-title mx-auto">Visitor Experiences</h2>
            </div>
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row justify-content-center">
                            <div class="col-lg-8 text-center">
                                <div class="testimonial-content p-4">
                                    <i class="fas fa-quote-left fa-2x text-success mb-4"></i>
                                    <p class="lead">My visit to Plateau State was truly unforgettable. The hospitality of the people and the natural beauty of the landscape exceeded all my expectations.</p>
                                    <div class="mt-4">
                                        <h5>Aisha Mohammed</h5>
                                        <p class="text-muted">From Lagos, Nigeria</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-lg-8 text-center">
                                <div class="testimonial-content p-4">
                                    <i class="fas fa-quote-left fa-2x text-success mb-4"></i>
                                    <p class="lead">The cultural festivals in Plateau are a vibrant display of tradition and community spirit. I've never experienced anything like it!</p>
                                    <div class="mt-4">
                                        <h5>John Peterson</h5>
                                        <p class="text-muted">From London, UK</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-success text-white">
        <div class="container text-center py-5">
            <h2 class="mb-4">Ready to Explore Plateau State?</h2>
            <p class="lead mb-4">Create an account to book tours, save favorite destinations, and get exclusive offers</p>
            <a href="#" class="btn btn-light btn-lg px-5 me-3">Sign Up Now</a>
            <a href="#" class="btn btn-outline-light btn-lg px-5">Login</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5>Plateau Tourism</h5>
                    <p>Promoting the rich cultural heritage and natural beauty of Plateau State, Nigeria.</p>
                    <div class="mt-3">
                        <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Destinations</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Booking</a></li>
                        <li><a href="#" class="text-white text-decoration-none">About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">FAQ</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Contact</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Terms of Service</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Newsletter</h5>
                    <p>Subscribe to our newsletter for updates on new destinations and events.</p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email address">
                            <button class="btn btn-success" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="row">
                <div class="col text-center">
                    <p>&copy; 2023 Plateau State Tourism Management System. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>