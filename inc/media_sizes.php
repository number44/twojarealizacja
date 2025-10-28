<?php
if (!function_exists('my_custom_image_sizes')) {
    function my_custom_image_sizes()
    {


        add_image_size('card_medium-sm', 64, 48, true);
        add_image_size('card_medium-lg', 640, 480, true);

        // add_image_size('card_medium-sm', 23, 7, true);
        // add_image_size('card_medium-lg', 460, 142, true);


        // add_image_size('lightbox-sm', 8, 800);
        // add_image_size('lightbox-lg', 800, 9999);

        // add_image_size('card_large-sm', 23, 20, true);
        // add_image_size('card_large-lg', 460, 400, true);



        // add_image_size('card_small-sm', 20, 19, true);
        // add_image_size('card_small-lg', 200, 190, true);

        // add_image_size('advert_small-sm', 32, 13, true);
        // add_image_size('advert_small-lg', 320, 130, true);

        // add_image_size('advert_medium-sm', 20, 19, true);
        // add_image_size('advert_medium-lg', 464, 264, true);

        // add_image_size('advert_large-sm', 20, 19, true);
        // add_image_size('advert_large-lg', 950, 200, true);

        // add_image_size('carousel_large-sm', 20, 50, true);
        // add_image_size('carousel_large-lg', 2048, 494, true);

        // add_image_size('carousel_medium-sm', 4, 4, true);
        // add_image_size('carousel_medium-lg', 400, 400, true);

        // add_image_size('catalog-sm', 46, 15, true);
        // add_image_size('catalog-lg', 464, 154, true);

        // add_image_size('logo_large-sm', 19, 19, true);
        // add_image_size('logo_large-lg', 190, 190, true);

        // add_image_size('logo_medium-sm', 12, 12, true);
        // add_image_size('logo_medium-lg', 120, 120, true);

        // add_image_size('logo_small-sm', 8, 8, true);
        // add_image_size('logo_small-lg', 80, 80, true);

        // // gallery
        // add_image_size('postheader_desktop-sm', 20, 8, true);
        // add_image_size('postheader_desktop-lg', 1016, 400, true);

        // add_image_size('postheader_mobile-sm', 10, 4, true);
        // add_image_size('postheader_mobile-lg', 508, 200, true);


        // add_image_size('gallery_medium-sm', 8, 9999); // Max width 800, height auto (no cropping)
        // add_image_size('gallery_medium-lg', 800, 9999); // Max width 800, height auto (no cropping)


    }
}


add_action('after_setup_theme', 'my_custom_image_sizes');