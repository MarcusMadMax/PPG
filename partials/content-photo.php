<?php
$terms = get_the_terms( get_the_ID(), 'event' );

$classes = '';
foreach($terms as $term){
    $classes .= $term->slug . ' ';
}

?>

<div class="mix <?php echo $classes?> events">
    <a href="<?php echo get_field('link')?>">
        <img src="<?php echo get_field('photo')?>" alt="">
    </a>
</div>

        