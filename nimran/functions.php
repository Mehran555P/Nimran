<?php
function myshop_register_menus()
{
    register_nav_menus([
        'home_menu' => 'منوی اصلی سایت',
    ]);
}
add_action('after_setup_theme', 'myshop_register_menus');

function my_remove_default_pages()
{
    $pages = ['sample-page', 'checkout', 'my-account', 'shop', 'about'];
    foreach ($pages as $slug) {
        $page = get_page_by_path($slug);
        if ($page) {
            wp_delete_post($page->ID, true); // حذف دائم
        }
    }
}
add_action('after_setup_theme', 'my_remove_default_pages');