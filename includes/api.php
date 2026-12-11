<?php

if (!defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', function () {
    register_rest_route('catalyst/v1', '/flipbook', [
        'methods' => 'GET',

        'callback' => function () {
            // TEMP
            // I need to devise a way to find the latest flip book that is in English
            $shortcode = '[3d-flip-book mode="thumbnail-lightbox" id="890" classes="big-flipbook"][/3d-flip-book]';

            $html = do_shortcode($shortcode);

            return [
                'html' => $html
            ];
        },

        'permission_callback' => '__return_true'
    ]);
});