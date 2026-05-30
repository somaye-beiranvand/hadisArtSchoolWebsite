<?php get_header();?>

<div class="pishro-breadcrumb">
    <div class="container">
        <?php
        echo pishro_breadcrumb();
        ?>
    </div>
</div>

<div class="container">
    <section class="hero-single">
        <div class="main-single-page">

            <?php while (have_posts()) : the_post();?>
                <article class="post-single">
                <header><h1><?php the_title()?></h1></header>
                <div class="content-single">
                    <?php the_content()?>
                </div>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </section>
</div>

<?php get_footer(); ?>
