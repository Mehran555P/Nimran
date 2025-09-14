<?php get_header(); ?>

<h2 class="text-3xl font-semibold text-[#2C2C2C] mb-6">آخرین محصولات</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php if (function_exists('wc_get_products')) :
        $products = wc_get_products(['limit' => 12]);

        if (!empty($products)) :
            foreach ($products as $product) : ?>
                <article class="bg-[#FDF6F0] rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
                    <a href="<?php echo get_permalink($product->get_id()); ?>">
                        <img src="<?php echo wp_get_attachment_url($product->get_image_id()); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="w-full h-48 object-cover rounded-t-lg">
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-[#2C2C2C] mb-2"><?php echo esc_html($product->get_name()); ?></h3>
                            <p class="text-[#2C2C2C] mb-2"><?php echo $product->get_price_html(); ?></p>
                            <a href="<?php echo esc_url(wc_get_cart_url() . '?add-to-cart=' . $product->get_id()); ?>"
                                class="inline-block bg-[#D2691E] text-white px-4 py-2 rounded hover:bg-[#B35617] mt-2 transition">
                                افزودن به سبد خرید
                            </a>
                        </div>
                    </a>
                </article>
            <?php endforeach;
        else : ?>
            <p class="text-gray-600">هیچ محصولی یافت نشد.</p>
        <?php endif; ?>
    <?php else : ?>
        <p class="text-red-500">ووکامرس نصب نشده است.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
