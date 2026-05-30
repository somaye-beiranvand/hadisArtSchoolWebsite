<?php
/*
Template Name: Archives
*/
 get_header() ?>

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
                <div class="title-archive"><?php echo get_the_archive_title();?></div>
                <div class="main-archive">
                    <?php while (have_posts()) : the_post();?>
                        <div class="post-item">
                            <div class="post-right">
                                <figure>
                                    <a href="<?php the_permalink(); ?>" target="_blank">
                                        <?php
                                        if ( has_post_thumbnail() ) {
                                            the_post_thumbnail(  );}
                                        else{?> <img src="<?php echo get_template_directory_uri().'/img/0.jpg' ?>"> <?php }?>
                                    </a>
                                </figure>
                            </div>
                            <div class="post-left">
                                <h2>
                                    <a href="<?php the_permalink(); ?>" target="_blank"><?php the_title() ?></a>
                                </h2>
                                <div class="down">
                                    <div class="post-meta"><?php the_time('d F Y'); ?></div>
                                    <div class="post-meta"><span>نویسنده</span>:<?php the_author() ?></div>
                                </div>
                                <div class="post-text">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
                <div class="pagination">
                    <?php echo paginate_links(array(
                            'prev_text' => 'قبلی',
                            'next_text'=>'بعدی'
                    ));?>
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