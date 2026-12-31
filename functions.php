<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', static function(){
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
});
