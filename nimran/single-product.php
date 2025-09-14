<?php get_header(); ?>

<?php
$product_id = get_the_ID();
$product = wc_get_product($product_id);

if (!$product) {
    echo '<p class="text-red-600">محصولی یافت نشد.</p>';
    get_footer();
    exit;
}
?>

<div class="container mx-auto px-6 py-8 bg-[#FDF6F0]">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- تصویر محصول -->
        <div class="product-images">
            <?php if (has_post_thumbnail($product_id)) : ?>
                <img src="<?php echo wp_get_attachment_url($product->get_image_id()); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="w-full h-auto rounded-lg shadow-sm">
            <?php else : ?>
                <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg">تصویر موجود نیست</div>
            <?php endif; ?>
        </div>

        <!-- جزئیات محصول -->
        <div class="product-details">
            <h1 class="text-3xl font-bold mb-4 text-[#2C2C2C]"><?php echo esc_html($product->get_name()); ?></h1>
            <p class="text-2xl text-[#2C2C2C] mb-4"><?php echo $product->get_price_html(); ?></p>
            <div class="mb-4 text-[#2C2C2C]">
                <?php echo wp_kses_post($product->get_description()); ?>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 mt-2">
                <a href="<?php echo esc_url(wc_get_cart_url() . '?add-to-cart=' . $product->get_id()); ?>"
                    class="inline-block bg-[#D2691E] text-white px-4 py-3 rounded hover:bg-[#B35617] transition">
                    افزودن به سبد خرید
                </a>
                <a href="<?php echo home_url(); ?>" class="inline-block bg-[#A65C1E] text-white px-4 py-3 rounded hover:bg-[#8C4A16] transition">
                    بازگشت به صفحه قبلی
                </a>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
