<div class="team-member">
        <img src="<?php echo get_field('photo')?>">
    <div class="title">
        <h3><?php the_title()?></h3>
        <h5><?php echo get_field('rank')?></h5>
    </div>
    <button class="tooltip_icon btn">My Story</button>
    <div class="modal tooltip_modal team-member-info">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close">X</span>
                <img src="<?php echo get_field('photo')?>">
                <div class="title">
                    <h3><?php the_title()?></h3>
                    <h5><?php echo get_field('inside_rank')?></h5>
                </div>
            </div>
            <div class="modal-body">
                <p><?php the_content()?></p>
                <div class="contact-member">
                    <a href="mailto:<?php echo get_field('email')?>"><i class="far fa-envelope"></i></a>
                    <a href="tel:<?php echo get_field('phone_number')?>"><i class="fas fa-mobile-alt"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>