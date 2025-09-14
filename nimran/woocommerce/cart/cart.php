<?php
defined('ABSPATH') || exit;
get_header();
?>

<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">سبد خرید شما</h1>

    <?php if (WC()->cart->is_empty()) : ?>
        <p class="text-gray-600">سبد خرید شما خالی است.</p>
        <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="mt-4 inline-block bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">
            بازگشت به فروشگاه
        </a>
    <?php else : ?>
        <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
            <table class="w-full border-collapse border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 text-left">محصول</th>
                        <th class="p-2 text-left">قیمت</th>
                        <th class="p-2 text-left">تعداد</th>
                        <th class="p-2 text-left">جمع جزئی</th>
                        <th class="p-2 text-left">حذف</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                        $_product   = $cart_item['data'];
                        $product_id = $cart_item['product_id'];
                    ?>
                        <tr class="border-b">
                            <td class="p-2 flex items-center space-x-4">
                                <?php echo $_product->get_image(['class' => 'w-16 h-16 object-cover rounded']); ?>
                                <span class="text-gray-800"><?php echo $_product->get_name(); ?></span>
                            </td>
                            <td class="p-2 text-gray-700"><?php echo wc_price($_product->get_price()); ?></td>
                            <td class="p-2">
                                <input type="number" class="border p-1 w-16 rounded" name="cart[<?php echo $cart_item_key; ?>][qty]" value="<?php echo $cart_item['quantity']; ?>" min="1">
                            </td>
                            <td class="p-2 text-gray-700"><?php echo wc_price($_product->get_price() * $cart_item['quantity']); ?></td>
                            <td class="p-2">
                                <a href="<?php echo wc_get_cart_remove_url($cart_item_key); ?>" class="text-red-600 hover:text-red-800">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">
                    ادامه خرید
                </a>
                <div class="text-xl font-bold text-gray-800">
                    جمع کل: <?php echo WC()->cart->get_cart_total(); ?>
                </div>
                <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">
                    به‌روزرسانی سبد
                </button>
            </div>
        </form>

        <div class="mt-6">
            <a href="<?php echo wc_get_checkout_url(); ?>" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">
                رفتن به پرداخت
            </a>
        </div>
    <?php endif; ?>
</div>

<?php
get_footer();
?>
