<?php get_header() ?>

<div class="pishro-breadcrumb">
    <div class="container">
        <?php
             echo pishro_breadcrumb();
        ?>
    </div>
</div>


<section class="hero-single">
    <div class="container">
        <div class="main-single">

            <?php while (have_posts()) : the_post();?>

            <article class="post-single">
                <header><h1><?php the_title() ?></h1></header>
                <div class="box-pm">
                    <div class="post-meta">
                        <i class="fa-regular fa-clock"></i>
                        <span><?php the_time('d F Y'); ?></span>
                    </div>
                    <div class="post-meta">
                        <i class="fa-regular fa-user"></i>
                        <span><?php the_author() ?></span>
                    </div>
                    <div class="post-meta">
                        <i class="fa-regular fa-folder"></i>
                        <?php the_category(', ') ?>
                    </div>
                </div>
                <figure><?php the_post_thumbnail(); ?></figure>
                <div class="content-single">
                    <?php the_content(); ?>
                </div>
                <div class="post-tag">
                    <span><i class="fa-solid fa-tags"></i>  برچسب ها: </span>
                    <?php the_tags('', ', ', ''); ?>
                </div>
            </article>

            <?php endwhile;
            wp_reset_postdata();
            ?>

            <div class="post-single">
                <div class="related-head">
                    <h4>مطالب مرتبط</h4>
                </div>
                <div class="owl-carousel owl-theme related-article-slider">

                    <?php
                    $related = get_posts( array(
                            'category__in' => wp_get_post_categories($post->ID),
                            'numberposts' => 4,
                            'post__not_in' => array($post->ID) ) );
                    if( $related ) foreach( $related as $post ) {
                    setup_postdata($post); ?>

                    <div class="item related-item">
                        <figure>
                            <?php
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail( 'small-post' );}
                            else{?> <img src="<?php echo get_template_directory_uri().'/img/0.jpg' ?>"> <?php }?>
                        </figure>
                        <h2>
                            <a href="<?php the_permalink(); ?>" target="_blank"><?php the_title() ?></a>
                        </h2>
                        <div class="down">
                            <div class="post-meta"><?php the_time('d F Y'); ?></div>
                            <div class="post-meta"><?php the_author() ?></div>
                        </div>
                    </div>

                    <?php }
                    wp_reset_postdata(); ?>
                </div>
            </div>

        </div>

        <?php if ( is_active_sidebar( 'hadis_blog' ) ) { ?>
            <aside class="side-single">
                <?php dynamic_sidebar('hadis_blog'); ?>
            </aside>
        <?php } ?>

    </div>
</section>


<?php get_footer() ?>