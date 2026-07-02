<?php if (have_posts()) { while (have_posts()) { the_post(); if (is_front_page()) { get_template_part('front-page'); } else { the_content(); } } } else { get_header(); ?>
<section class="page-header"><div class="container"><h1 class="title">Page not found</h1></div></section>
<?php get_footer(); } ?>
