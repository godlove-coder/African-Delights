<?php include 'header.php'; ?>

        <div class="container">
            <!-- HERO -->
            <section class="hero-section fade-in-hero">
                <h1>About Our Restaurant</h1>
                <p class="lead">Authentic Cameroonian Flavors from Buea</p>
                <p>Serving ndolé, eru, Achu & many other  traditional dishes since 2020</p>
            </section>

            <!-- TABS -->
            <section class="tabs-container">
                <div class="tab-buttons">
                    <button class="tab-btn active" onclick="openTab('history')"> Our Story</button>
                    <button class="tab-btn" onclick="openTab('team')">Our Team</button>
                </div>
                
                <div class="tab-content active" id="history">
                    <h2 style="color: var(--amber-orange);">Our Journey in Buea</h2>
                    <p class="lead">Started by local Cameroonian chefs passionate about preserving South-West culinary traditions passed down through generations.</p>
                    <p>From family kitchens to serving the Buea community daily with authentic flavors of ndolé, eru, and water fufu.</p>
                </div>
                
                <div class="tab-content" id="team">
                    <h2 style="color: var(--amber-orange);">CEC319 Project Team</h2>
                    
                    <!-- DROPDOWN -->
                    <div style="text-align:center;margin:3rem 0;">
                        <div class="dropdown">
                            <button class="dropdown-btn" onclick="toggleDropdown()"> Development Team <span style="margin-left:10px;">▼</span></button>
                            <ul class="dropdown-menu" id="teamDropdown">
                                <li class="dropdown-item">FAITH KISENG- About Page Developer</li>
                                <li class="dropdown-item">JOB - Home Page Developer</li>
                                <li class="dropdown-item">GODLOVE- Menu Page Developer</li>
                                <li class="dropdown-item">JEMIMAH- Registration Page Developer</li>
                                <li class="dropdown-item">BLESSING - Backend/Database Developer</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- TEAM CARDS -->
                    <div class="team-grid">
                        <div class="team-card">
                            <h3 style="color: var(--forest-green);">FAITH KISENG</h3>
                            <p class="fs-5 fw-bold text-success">About Page</p>
                            <p>Bootstrap Tabs | jQuery Fade | Responsive Design</p>
                        </div>
                        <div class="team-card">
                            <h3 style="color: var(--forest-green);">JOB</h3>
                            <p class="fs-5 fw-bold text-success">Home Page</p>
                            <p>Hero Sections | Animations | Carousels</p>
                        </div>
                        <div class="team-card">
                            <h3 style="color: var(--forest-green);">GODLOVE</h3>
                            <p class="fs-5 fw-bold text-success">Menu Page</p>
                            <p>Dynamic Content | Meal Listings</p>
                        </div>
                        <div class="team-card">
                            <h3 style="color: var(--forest-green);">JEMIMAH</h3>
                            <p class="fs-5 fw-bold text-success">Registration page</p>
                            <p>PHP Sessions | MySQL Database</p>
                        </div>
                        <div class="team-card">
                            <h3 style="color: var(--forest-green);">BLESSING</h3>
                            <p class="fs-5 fw-bold text-success">Backend</p>
                            <p>PHP Sessions | MySQL Database</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CAROUSEL -->
            <section class="carousel-container">
                <div class="carousel" id="carousel">
                    <div class="carousel-inner" id="carouselInner">
                        <div class="carousel-item active" style="background: var(--cream); color: var(--charcoal);">
                            <h2> Cameroonian Hospitality</h2>
                            <p class="lead">Traditional welcome with modern service</p>
                        </div>
                        <div class="carousel-item" style="background: var(--amber-orange); color: var(--charcoal);">
                            <h2> Fresh Local Ingredients</h2>
                            <p class="lead">Sourced daily from Buea markets</p>
                        </div>
                        <div class="carousel-item" style="background: var(--forest-green); color: var(--cream);">
                            <h2> Family Recipes</h2>
                            <p class="lead">Passed down through generations</p>
                        </div>
                    </div>
                    <div class="carousel-indicators" id="indicators"></div>
                    <button class="carousel-btn carousel-prev" onclick="moveCarousel(-1)">❮</button>
                    <button class="carousel-btn carousel-next" onclick="moveCarousel(1)">❯</button>
                </div>
            </section>
        </div>

<?php include 'footer.php'; ?>