<?php get_header()?>

<div data-index='4' class="wrapper contact-page">
    <main>

        <div class="contact-top-image">
            <img src="<?php echo get_template_directory_uri()?>/assets/img/backgrounds/contact-image.jpg" alt="PPG Events letterbox to CONTACT">
            <h1>Want to know more?<br>Here you can</h1>
        </div>

        <div class="contact-form-section"><?php the_content()?></div>

        <!----------------------------------------------------->
        <!----------------- Address Section ------------------->
        <!----------------------------------------------------->

        <div class="contact-address-section">
            <div class="contact-address-section-container">
            <div class="contact-auckland face" data-state="closed">
                <div class="face-content">
                    <h3>Auckland</h3>
                    <i class="fa-solid fa-chevron-down arrow-down"></i>
                </div>            
            </div>
            <div class="contact-addresses">
                <ul>
                    <li>
                        <div class="phone-container address">
                            <a href="tel:09 30 4 0036">
                                <div class="icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div class="phone">
                                    <h3><span>Phone</span><br>+64 09 304 0036</h3>
                                </div>
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="email-container address">
                            <a href="mailto:info@ppgevents.co.nz">
                                <div class="icon">
                                    <i class="far fa-envelope"></i>
                                </div>
                                <div class="email">
                                    <h3><span>E-mail</span><br>info@ppgevents.co.nz</h3>
                                </div>
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="address-container address">
                            <div class="container-address">
                                <div class="icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="street-address">
                                    <h3><span>Address</span><br>PPG Events (Parnell Partners Group)<br>
                                        Unit 6, 349 Remuera Road<br>Auckland 1050<br>New Zealand</h3>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="contact-queenstown face" data-state="closed">
                <div class="face-content">
                    <h3>Queenstown</h3>
                    <i class="fa-solid fa-chevron-down arrow-down"></i>
                </div>
            </div>
            <div class="contact-addresses">
                <ul>
                    <li>
                        <div class="phone-container address">
                            <a href="tel: +64 3 6693 354">
                                <div class="icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div class="phone">
                                    <h3><span>Phone</span><br>+64 03 669 3 354</h3>
                                </div>
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="email-container address">
                            <a href="Queenstown@ppgevents.co.nz">
                                <div class="icon">
                                    <i class="far fa-envelope"></i>
                                </div>
                                <div class="email">
                                    <h3><span>E-mail</span><br>Queenstown@ppgevents.co.nz</h3>
                                </div>
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="address-container address">
                            <div class="container-address">
                                <div class="icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="street-address">
                                    <h3><span>Address</span><br>PPG Events (Parnell Partners Group)<br>
                                        33 Brookes Road, Frankton<br>Queenstown 9300<br>New Zealand
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </main>
</div>

<?php get_footer()?>