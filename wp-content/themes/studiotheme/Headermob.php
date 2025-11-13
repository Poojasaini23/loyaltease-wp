<div class="social-site-icons ">
    <?php $Case = get_field('social_media_repeater', "options");
    if (is_array($Case)) {
        foreach ($Case as $Case_list) {
    ?>
            <div class="social-icon-app">
                <!-- <a target="_blank" href="<?php echo $Case_list['icon_link']; ?>"> -->
                <?php echo $Case_list['icon']; ?>
                <!-- </a> -->
            </div>
    <?php
        }
    }
    ?>
</div>
<div class="Header-contact-button"> <a href="<?php echo get_home_url(); ?>/contact-us-loyally" class="base-btn">Get quote</a></div>