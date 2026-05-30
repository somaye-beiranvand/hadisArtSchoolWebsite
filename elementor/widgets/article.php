<?php

class hadis_article extends \Elementor\Widget_Base {

    public function get_name() {
        return 'hadis_article';
    }

    public function get_title() {
        return 'اخبار';
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return [ 'hadis_widgets' ];
    }

    public function get_keywords() {
        return [ 'article'];
    }
    protected function register_controls() {

        $this->start_controls_section(
            'article_section',
            [
                'label' => 'المان اخبار',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => 'عنوان',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'مطالب بیشتر',
                'label_block' => true,
            ]
        );
        $this->add_control(
            'link',
            [
                'label' => 'لینک',
                'type' => \Elementor\Controls_Manager::URL,
                'options' => [ 'url', 'is_external', 'nofollow' ],
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        ?>
        <section class="hero-news">
            <div class="container">
                <?php if ($settings['title']) { ?>
                    <div class="title-news">
                        <h4>جدیدترین اخبار هنرستان</h4>
                        <?php
                        $target = $settings['link']['is_external'] ? 'target="_blank"' : '';
                        $nofollow = $settings['link']['nofollow'] ? 'rel="nofollow"' : '';
                        ?>
                        <a <?php echo $target,$nofollow; ?> href="<?php echo $settings['link']['url']; ?>"><?php echo $settings['title']; ?></a>
                    </div>
                <?php } ?>

                <div class="owl-carousel owl-theme news-slider">

                    <?php
                    $article_args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 10,
                        'no_found_rows' => true,
                    );
                    $small_post = new WP_Query($article_args);

                    if ($small_post->have_posts()) {
                        while ($small_post->have_posts()) : $small_post->the_post(); ?>
                            <div class="item news-item">
                                <a href="<?php the_permalink(); ?>">
                                    <figure>
                                        <?php the_post_thumbnail(); ?>
                                    </figure>
                                </a>
                                <div class="post-meta"><?php the_time('d F Y'); ?></div>
                                <h2>
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                            </div>
                        <?php
                        endwhile;
                    }
                    wp_reset_postdata();
                    ?>

                </div>
            </div>
        </section>
        <script>
            $(function (){
                $('.news-slider').owlCarousel({
                    loop:true,
                    margin:0,
                    nav:true,
                    rtl: true,
                    dots: true,
                    navText : "",
                    responsive:{
                        0:{
                            items:1
                        },
                        576:{
                            items:2
                        },
                        768:{
                            items:3
                        },
                        992:{
                            items:4
                        },
                        1200:{
                            items:4
                        }
                    }
                })
            })
        </script>
        <?php
    }

}
