<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body <?php body_class('bg-[#FDF6F0]'); ?>>

<header class="bg-[#FDF6F0] shadow-sm">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <!-- لوگو + منو دسکتاپ -->
        <div class="flex items-center space-x-8">
            <!-- لوگو -->
            <h1 class="text-2xl font-bold text-[#2C2C2C] flex items-center space-x-2">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center space-x-2">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Nimran Logo" class="w-8 h-8">
                    <span>Nimran</span>
                </a>
            </h1>

            <!-- منوی دسکتاپ -->
            <?php
            wp_nav_menu(array(
                'theme_location' => 'home_menu',
                'container'      => false,
                'menu_class'     => 'hidden md:flex space-x-6 text-[#2C2C2C] font-medium',
                'fallback_cb'    => false,
            ));
            ?>
        </div>

        <!-- سبد خرید و دکمه موبایل (آیکون‌ها بدون تغییر) -->
        <div class="flex items-center space-x-4">
            <a href="<?php echo wc_get_cart_url(); ?>" class="relative text-[#2C2C2C] hover:text-[#4A4A4A]">
                <svg class="w-6 h-6 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m5-9v9m4-9v9m5-9l2 9" />
                </svg>
                <span
                    class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full">
                    <?php echo WC()->cart->get_cart_contents_count(); ?>
                </span>
            </a>

            <button id="mobile-menu-button" class="md:hidden text-[#2C2C2C] focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- منوی موبایل -->
    <div id="mobile-menu" class="md:hidden hidden bg-[#FDF6F0] shadow-sm">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'home_menu',
            'container'      => false,
            'menu_class'     => 'flex flex-col space-y-2 p-4 text-[#2C2C2C] font-medium',
            'fallback_cb'    => false,
        ));
        ?>
    </div>

    <!-- اسکریپت باز/بسته کردن منوی موبایل -->
    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</header>

<main class="container mx-auto px-6 py-8">
