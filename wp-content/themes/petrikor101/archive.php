<h1>My Custom Theme</h1>
<h2><?php the_archive_title() ?></h2>

<?php
while (have_posts()) {
    the_post(); ?>
    <div class="post page-width">
        <h3><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h3>
    </div>

<?php } ?>

<?php get_footer() ?>