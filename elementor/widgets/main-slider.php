<?php
class hadis_main_slider extends \Elementor\Widget_Base {

    public function get_name(): string {
        return 'main-slider';
    }

    public function get_title(): string {
        return 'اسلایدر اختصاصی حدیث';
    }

    public function get_icon(): string {
        return 'eicon-slides';
    }

    public function get_categories(): array {
        return [ 'hadis_widgets' ];
    }

    public function get_keywords(): array {
        return [ 'slide', 'slider', 'slideshow' ];
    }

    protected function register_controls(): void {
        $this->start_controls_section(
            'slider_section',
            [
                'label' => 'تنظیمات اسلایدر',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'main_slider_list',
            [
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'image_main_slider',
                        'label' => 'انتخاب تصویر',
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name' => 'url_main_slider',
                        'label' => 'لینک اسلاید',
                        'type' => \Elementor\Controls_Manager::URL,

                    ],
                ],

                'default' => [
                    [
                        'image_main_slider' => esc_html__( 'Title #1', 'textdomain' ),
                        'url_main_slider' => esc_html__( 'Item content. Click the edit button to change this text.', 'textdomain' ),
                    ],
                ],
                'title_field' => 'اسلایدر',
            ]
        );


        $this->end_controls_section();
    }

    protected function render(): void {
        $settings = $this->get_settings_for_display();
        $sliders = $settings['main_slider_list'];
        ?>

        <section class="main-slider">
            <div class="owl-carousel owl-theme m-slider">

                <?php
                foreach ($sliders as $slider) {?>
                    <div class="item"><a href="<?php echo $slider['url_main_slider']['url']; ?>"><img src="<?php echo $slider['image_main_slider']['url'];?>"></a></div>
                <?php
                }
                ?>

            </div>
        </section>

        <script>
            $(function (){
                $('.m-slider').owlCarousel({
                    loop:true,
                    margin:0,
                    nav:true,
                    rtl:true,
                    navText:[],
                    responsive:{
                        0:{
                            items:1
                        },
                        600:{
                            items:1
                        },
                        1000:{
                            items:1
                        }
                    }
                })
            })
        </script>
        <?php
    }
}




