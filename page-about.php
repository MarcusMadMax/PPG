<?php get_header()?>

<div data-index='1' class='wrapper about-page'>
    <main>

        <!-------------------------------------------------->
        <!----------------- Top Section ------------------>
        <!-------------------------------------------------->
        <div class="top-section">
            <div class="main-img">
                <img src="<?php echo get_template_directory_uri()?>/assets/img/amaricas-cup/team-nz2020.webp" alt="Team New Zealand racing Luna Rossa PPG Events">
            </div>
        </div>

        <!-------------------------------------------------->
        <!----------------- Abut Section ------------------>
        <!-------------------------------------------------->
        <div class="about-section">
            <?php get_template_part('global-experience')?>
        </div>

        <!-------------------------------------------------->
        <!----------------- Image Section ------------------->
        <!-------------------------------------------------->

        <div class="image-section">
            <img src="<?php echo get_template_directory_uri()?>/assets/img/amaricas-cup/ConventionsToyotaEvent_Sels_1028_DS8_0480.webp" alt="PPG clien Toyota at the Americas Cup">
        </div>

        <!------------------------------------------------------->
        <!----------------- Clients Section ------------------->
        <!------------------------------------------------------->

        <?php get_template_part('client')?>

        <!------------------------------------------------------------>
        <!------------------ Certifcation Section -------------------->
        <!------------------------------------------------------------>

        <div class="certification-section">
            <?php get_template_part('certifications-text')?>
            <?php get_template_part('single-certification')?>
        </div>

        <!------------------------------------------------------------>
        <!------------------ Mission Statement ----------------------->
        <!------------------------------------------------------------>

        <?php get_template_part('mission-statement')?>

        <!------------------------------------------------------------>
        <!---------------- Sustainability Policy --------------------->
        <!------------------------------------------------------------>

        <?php get_template_part('sustainability')?>

    </main>
</div>

<?php get_footer()?>