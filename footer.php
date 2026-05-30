<footer>
    <div class="footer-box">
        <div class="container">
            <?php if ( is_active_sidebar( 'hadis_footer_one' ) ) { ?>
                <aside class="footer-widget footer-about">
                    <?php dynamic_sidebar('hadis_footer_one'); ?>
                </aside>
            <?php } ?>

            <?php if ( is_active_sidebar( 'hadis_footer_two' ) ) { ?>
                <aside class="footer-widget">
                    <?php dynamic_sidebar('hadis_footer_two'); ?>
                </aside>
            <?php } ?>

            <?php if ( is_active_sidebar( 'hadis_footer_three' ) ) { ?>
                <aside class="footer-widget">
                    <?php dynamic_sidebar('hadis_footer_three'); ?>
                </aside>
            <?php } ?>

            <?php if ( is_active_sidebar( 'hadis_footer_four' ) ) { ?>
                <aside class="footer-widget">
                    <?php dynamic_sidebar('hadis_footer_four'); ?>
                </aside>
            <?php } ?>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="right">
                <p>تمامی حقوق و مطالب سایت برای هنرستان حدیث محفوظ می باشد.</p>
            </div>
            <div class="left">
                <span>طراحی شده توسط سمیه بیرانوند (معاون فنی هنرستان حدیث)</span>
                <a id="scrollUp" href="#top" style="position: fixed; z-index: 2147483647;"><svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.99922 14.4001L6.99922 1.6001M6.99922 1.6001L11.7992 6.4001M6.99922 1.6001L2.19922 6.4001" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>رفتن به بالا</span></a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer();?>
</body>
</html>
