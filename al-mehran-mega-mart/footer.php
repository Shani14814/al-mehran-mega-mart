<?php
/**
 * AL-MEHRAN MEGA MART — Production Footer Template
 * Location: Batkhela, Malakand, KPK
 * Agency Credit: Zeelman Digital Marketing Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-300 border-t border-slate-900 pt-12 pb-24 md:pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-slate-800">
                
                <div>
                    <div class="flex items-center mb-4">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block no-underline">
                            <img src="https://almehrangroup.com/wp-content/uploads/2026/08/ChatGPT-Image-Aug-31-2026-12_41_46-PM.png" alt="AL-MEHRAN MEGA MART" class="h-10 md:h-12 w-auto object-contain" />
                        </a>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Your premier local supermarket in Batkhela, Malakand. Providing authentic groceries, household items, cooking essentials, and personal care at fair prices with fast Cash on Delivery.
                    </p>
                    <div class="flex items-center gap-3 text-gold-400 text-xs font-bold">
                        <i class="fas fa-shield-alt text-base"></i> 100% Original Products Guaranteed
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold text-xs mb-4 uppercase tracking-wider border-b border-slate-800 pb-2 font-heading">Popular Categories</h4>
                    <ul class="space-y-2 text-xs">
                        <?php
                        $categories = get_terms( array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => false,
                            'number'     => 6,
                            'exclude'    => get_option('default_product_cat'),
                        ) );
                        if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
                            foreach ( $categories as $cat ) :
                        ?>
                            <li>
                                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="hover:text-gold-400 transition-colors flex items-center gap-2 no-underline text-inherit">
                                    <i class="fas fa-chevron-right text-[9px] text-slate-600"></i> <?php echo esc_html( $cat->name ); ?>
                                </a>
                            </li>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-xs mb-4 uppercase tracking-wider border-b border-slate-800 pb-2 font-heading">Customer Care</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li>
                            <a href="<?php echo esc_url( home_url( '/track-order' ) ); ?>" class="hover:text-gold-400 flex items-center gap-1.5 no-underline text-inherit">
                                <i class="fas fa-route text-gold-400"></i> Track Your Order
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="hover:text-gold-400 flex items-center gap-1.5 no-underline text-inherit">
                                <i class="fas fa-headset text-gold-400"></i> Store Location & Contact
                            </a>
                        </li>
                        <li class="pt-2">
                            <span class="text-slate-400 block mb-1.5">Accepted Payment Methods:</span>
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-emerald-400 font-bold bg-emerald-950/80 px-2 py-0.5 rounded-lg text-[10px] border border-emerald-800/80 inline-flex items-center">
                                    <i class="fas fa-money-bill-wave mr-1"></i> COD
                                </span>
                                <div class="bg-white rounded-md px-1.5 py-0.5 inline-flex items-center h-6 border border-slate-700 amm-water-hover" title="Easypaisa">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/easypaisa.png'); ?>" alt="Easypaisa" class="h-3.5 w-auto object-contain" />
                                </div>
                                <div class="bg-white rounded-md px-1.5 py-0.5 inline-flex items-center h-6 border border-slate-700 amm-water-hover" title="JazzCash">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/jazzcash.png'); ?>" alt="JazzCash" class="h-3.5 w-auto object-contain" />
                                </div>
                                <div class="bg-white rounded-md px-1.5 py-0.5 inline-flex items-center h-6 border border-slate-700 amm-water-hover" title="UPaisa">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/upaisa.png'); ?>" alt="UPaisa" class="h-3.5 w-auto object-contain" />
                                </div>
                                <div class="bg-white rounded-md px-1.5 py-0.5 inline-flex items-center h-6 border border-slate-700 amm-water-hover" title="PayPak">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/paypak.png'); ?>" alt="PayPak" class="h-3.5 w-auto object-contain" />
                                </div>
                                <div class="bg-white rounded-md px-1.5 py-0.5 inline-flex items-center h-6 border border-slate-700 amm-water-hover" title="Visa">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/visa.png'); ?>" alt="Visa" class="h-3.5 w-auto object-contain" />
                                </div>
                                <div class="bg-white rounded-md px-1.5 py-0.5 inline-flex items-center h-6 border border-slate-700 amm-water-hover" title="Bank Transfer">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/bank-transfer.png'); ?>" alt="Bank Transfer" class="h-3.5 w-auto object-contain" />
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-xs mb-4 uppercase tracking-wider border-b border-slate-800 pb-2 font-heading">Store Address</h4>
                    <ul class="space-y-3 text-xs">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-map-marker-alt text-brand-500 mt-0.5"></i>
                            <span> Batkhela,Dargai  Malakand, KPK, Pakistan</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-phone text-gold-400"></i>
                            <a href="tel:+923443838170" class="hover:text-gold-400 font-bold no-underline text-inherit">+92 344 3838170</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fab fa-whatsapp text-emerald-400 text-sm"></i>
                            <a href="https://wa.me/923443838170" target="_blank" rel="noreferrer" class="hover:text-emerald-400 font-bold no-underline text-inherit">
                                WhatsApp: +92 344 3838170
                            </a>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-clock text-amber-400"></i>
                            <span>9:00 AM – 9:00 PM (Seven Days a Week)</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="pt-6 flex flex-col md:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <div>
                    &copy; <?php echo date( 'Y' ); ?> AL-MEHRAN Group. All Rights Reserved. Servicing Batkhela/Dargai, Malakand, KPK.
                </div>
                <div>
                    <a href="https://www.facebook.com/zeeshan.marketingg/" target="_blank" rel="noreferrer" class="text-gold-400 hover:underline font-bold">Developed by Zeeshan Shani | Zeelman Digital Marketing Agency</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 py-1.5 px-3 flex justify-around items-center shadow-lg">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-center py-1 text-slate-500 hover:text-brand-800 no-underline">
            <i class="fas fa-home text-base"></i>
            <span class="text-[10px] mt-0.5">Home</span>
        </a>
        <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url( wc_get_page_permalink( 'shop' ) ) : esc_url( home_url( '/shop' ) ); ?>" class="flex flex-col items-center py-1 text-slate-500 hover:text-brand-800 no-underline">
            <i class="fas fa-store text-base"></i>
            <span class="text-[10px] mt-0.5">Shop</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/#today-deals' ) ); ?>" class="flex flex-col items-center py-1 text-slate-500 hover:text-brand-800 no-underline">
            <i class="fas fa-bolt text-base text-amber-500"></i>
            <span class="text-[10px] mt-0.5">Deals</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/track-order' ) ); ?>" class="flex flex-col items-center py-1 text-slate-500 hover:text-brand-800 no-underline">
            <i class="fas fa-route text-base"></i>
            <span class="text-[10px] mt-0.5">Track</span>
        </a>
        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="flex flex-col items-center py-1 text-brand-800 relative no-underline">
            <i class="fas fa-shopping-basket text-base"></i>
            <span class="text-[10px] mt-0.5 font-bold">Cart</span>
            <span class="amm-mobile-cart-badge absolute -top-1 right-2 bg-gold-500 text-slate-950 text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center">
                <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : '0'; ?>
            </span>
        </a>
    </div>

    <!-- ADDED TO CART CONFIRMATION POPUP MODAL -->
    <div id="amm-added-to-cart-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm hidden">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl border-2 border-emerald-500 animate-fade-in relative">
            <button type="button" onclick="ammCloseCartModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 text-lg">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-2xl mx-auto shadow-inner">
                <i class="fas fa-check"></i>
            </div>
            
            <div>
                <h3 class="text-base font-extrabold text-slate-900 font-heading">Successfully Added to Cart!</h3>
                <p class="text-xs text-slate-500 mt-1">Aapka item shopping cart me shamil kar diya gaya hai.</p>
            </div>

            <div class="grid grid-cols-1 gap-2 pt-2">
                <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="w-full bg-brand-800 hover:bg-brand-900 text-white font-extrabold py-3 rounded-2xl shadow-md text-xs uppercase tracking-wider flex items-center justify-center gap-2 no-underline font-heading">
                    Proceed to Checkout (COD) <i class="fas fa-arrow-right"></i>
                </a>
                
                <button type="button" onclick="ammCloseCartModal()" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold py-2.5 rounded-2xl text-xs uppercase tracking-wider font-heading">
                    Continue Shopping
                </button>
            </div>
        </div>
    </div>

    <!-- UNIVERSAL POPUP TRIGGER SCRIPT -->
    <script>
    function ammOpenCartModal() {
        var modal = document.getElementById('amm-added-to-cart-modal');
        if(modal) {
            modal.classList.remove('hidden');
        }
    }

    function ammCloseCartModal() {
        var modal = document.getElementById('amm-added-to-cart-modal');
        if(modal) {
            modal.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Intercept form submissions for Add to Cart
        document.body.addEventListener('submit', function(e) {
            var form = e.target.closest('form.cart');
            if (form) {
                e.preventDefault();
                var formData = new FormData(form);
                
                // Ensure add-to-cart ID is present
                var submitBtn = form.querySelector('[type="submit"]');
                if (submitBtn && submitBtn.name === 'add-to-cart' && !formData.has('add-to-cart')) {
                    formData.append('add-to-cart', submitBtn.value);
                }

                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                }).then(function() {
                    ammOpenCartModal();
                    // Update mobile cart badge count if available
                    var badge = document.querySelector('.amm-mobile-cart-badge');
                    if (badge) {
                        var count = parseInt(badge.innerText || '0') + parseInt(formData.get('quantity') || 1);
                        badge.innerText = count;
                    }
                }).catch(function(err) {
                    form.submit(); // fallback to normal submit if fetch fails
                });
            }
        });

        // Intercept standard Ajax Add to Cart buttons
        document.body.addEventListener('click', function(e) {
            var btn = e.target.closest('.add_to_cart_button, .ajax_add_to_cart');
            if (btn) {
                setTimeout(function() {
                    ammOpenCartModal();
                }, 500);
            }
        });
    });

    // jQuery WooCommerce Event Fallback
    if (typeof jQuery !== 'undefined') {
        jQuery(document.body).on('added_to_cart', function() {
            ammOpenCartModal();
        });
    }

    // SITE-WIDE WATER RIPPLE CLICK & HOVER INTERACTION
    document.addEventListener('click', function(e) {
        var target = e.target.closest('.amm-water-hover, button, .button, a.bg-brand-800, a.bg-emerald-600, .amm-payment-badge, .amm-home-product-card');
        if (!target) return;
        
        var rect = target.getBoundingClientRect();
        var ripple = document.createElement('span');
        ripple.className = 'amm-water-ripple-wave';
        var size = Math.max(rect.width, rect.height);
        var x = e.clientX - rect.left - size / 2;
        var y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        target.appendChild(ripple);
        
        setTimeout(function() {
            if (ripple && ripple.parentNode) {
                ripple.parentNode.removeChild(ripple);
            }
        }, 650);
    });
    </script>

<?php wp_footer(); ?>
</body>
</html>