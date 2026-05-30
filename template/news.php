<section class="hero-news">
    <div class="container">
        <div class="title-news">
            <h4>جدیدترین اخبار هنرستان</h4>
            <a href="<?php echo get_year_link(2025) ?>">مطالب بیشتر</a>
        </div>
        <div class="owl-carousel owl-theme news-slider">
            <?php
            if(have_posts()) : while(have_posts()) : the_post(); ?>
            <div class="item news-item">
                <a href="<?php the_permalink(); ?>">
                    <figure>
                       <?php the_post_thumbnail(); ?>
                    </figure>
                </a>
                <h2>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
            </div>
            <?php endwhile; endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>
