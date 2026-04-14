<?php get_header() ?>
<?php
while (have_posts()) {
    the_post(); ?>
    <div class="post page-width">
        <p>This is a page not a post</p>
        <h2><?php the_title() ?></h2>
        <div class="content">
            <?php the_content() ?>
        </div>
    </div>

<?php } ?>
<?php get_footer() ?>