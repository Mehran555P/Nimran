<?php get_header(); ?>

<h2 class="text-3xl font-semibold text-[#2C2C2C] mb-6">محصولات ما</h2>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php
    $args = array(
        'limit' => 12,
        'status' => 'publish'
    );
    $products = wc_get_products($args);

    foreach ($products as $product) : ?>
        <div class="bg-[#FDF6F0] rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
            <a href="<?php echo get_permalink($product->get_id()); ?>">
                <?php echo $product->get_image('medium', ['class' => 'w-full h-48 object-cover rounded-t-lg']); ?>
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-[#2C2C2C] mb-2"><?php echo $product->get_name(); ?></h3>
                    <p class="text-[#2C2C2C] font-medium"><?php echo $product->get_price_html(); ?></p>
                </div>
            </a>
            <a href="<?php echo esc_url(wc_get_cart_url() . '?add-to-cart=' . $product->get_id()); ?>"
                class="mt-2 w-full inline-block bg-[#D2691E] text-white py-2 px-3 rounded-lg hover:bg-[#B35617] transition text-center">
                افزودن به سبد خرید
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php get_footer(); ?>
