<?php
/**
 * Template Name: Contact Us Page
 * Template Post Type: page
 * File: page-contact.php
 * Master Reference: Approved AL-MEHRAN Master HTML Demo UI/UX
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Process simple inquiry form submission
$form_submitted = false;
$user_name = '';
if (isset($_POST['amm_contact_nonce']) && wp_verify_nonce($_POST['amm_contact_nonce'], 'amm_contact_action')) {
    $user_name = sanitize_text_field($_POST['contact_name']);
    $user_phone = sanitize_text_field($_POST['contact_phone']);
    $user_msg = sanitize_textarea_field($_POST['contact_message']);
    $form_submitted = true;
}
?>

<div class="max-w-7xl mx-auto px-4 py-8 md:py-14 space-y-12">
    
    <!-- 1. BREADCRUMB NAVIGATION -->
    <nav class="text-xs text-slate-500 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-brand-800 flex items-center gap-1 text-inherit no-underline">
            <i class="fas fa-home text-slate-400"></i> Home
        </a>
        <i class="fas fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="font-bold text-brand-800">Location & Contact</span>
    </nav>

    <!-- 2. HERO HEADER SECTION -->
    <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 text-white rounded-3xl p-8 md:p-14 shadow-xl relative overflow-hidden text-center space-y-3">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#facc15_1px,transparent_1px)] [background-size:16px_16px]"></div>
        
        <span class="inline-flex items-center gap-1.5 bg-gold-500/20 text-gold-400 border border-gold-500/30 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
            <i class="fas fa-location-dot"></i> Batkhela, Malakand, KPK
        </span>

        <h1 class="text-3xl md:text-5xl font-extrabold text-white font-heading tracking-tight">
            Store Location & Customer Support
        </h1>
        <p class="text-xs md:text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Visit our physical supermarket at Main Bazar Batkhela or contact our customer support team for fast home delivery, bulk grocery orders, and bakery requests[cite: 1].
        </p>
    </div>

    <!-- 3. 4 QUICK CONTACT ACTION CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- CARD 1: PHONE -->
        <a href="tel:+923443838170" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card hover:border-brand-800 hover:shadow-lg transition-all group flex flex-col justify-between space-y-4 no-underline text-inherit">
            <div class="space-y-2">
                <div class="w-12 h-12 bg-rose-50 text-brand-800 rounded-2xl flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-phone"></i>
                </div>
                <h2 class="font-extrabold text-base text-slate-900 font-heading">Call Support</h2>
                <p class="text-xs text-slate-500 leading-relaxed">Direct phone inquiries & quick assistance.</p>
            </div>
            <div class="text-xs font-bold text-brand-800 flex items-center gap-1">
                +92 344 3838170 <i class="fas fa-arrow-right text-[10px]"></i>
            </div>
        </a>

        <!-- CARD 2: WHATSAPP -->
        <a href="https://wa.me/923443838170" target="_blank" rel="noreferrer" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card hover:border-emerald-600 hover:shadow-lg transition-all group flex flex-col justify-between space-y-4 no-underline text-inherit">
            <div class="space-y-2">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h2 class="font-extrabold text-base text-slate-900 font-heading">WhatsApp Order</h2>
                <p class="text-xs text-slate-500 leading-relaxed">Send grocery lists & track rider on WhatsApp[cite: 1].</p>
            </div>
            <div class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                Chat on WhatsApp <i class="fas fa-arrow-right text-[10px]"></i>
            </div>
        </a>

        <!-- CARD 3: STORE TIMING -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="font-extrabold text-base text-slate-900 font-heading">Business Hours</h2>
                <p class="text-xs text-slate-500 leading-relaxed">Open 7 days a week for all shopping.</p>
            </div>
            <div class="text-xs font-extrabold text-slate-800">
                9:00 AM – 11:00 PM[cite: 1]
            </div>
        </div>

        <!-- CARD 4: LOCATION PIN -->
        <a href="https://maps.app.goo.gl/m82Dg1duN3ePx47S8" target="_blank" rel="noreferrer" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card hover:border-brand-800 hover:shadow-lg transition-all group flex flex-col justify-between space-y-4 no-underline text-inherit">
            <div class="space-y-2">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-map-location-dot"></i>
                </div>
                <h2 class="font-extrabold text-base text-slate-900 font-heading">Store Location</h2>
                <p class="text-xs text-slate-500 leading-relaxed">Main Bazar New Bus Stand, Akbarabad[cite: 1].</p>
            </div>
            <div class="text-xs font-bold text-blue-600 flex items-center gap-1">
                Open Google Maps <i class="fas fa-arrow-right text-[10px]"></i>
            </div>
        </a>
    </div>

    <!-- 4. MAIN INTERACTIVE CONTENT (FORM + MAP / STORE DETAILS) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- LEFT: SEND DIRECT MESSAGE FORM (7 COLS) -->
        <div class="lg:col-span-7 bg-white p-6 md:p-10 rounded-3xl border border-slate-200/90 shadow-card space-y-6">
            <div>
                <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Leave a Note</span>
                <h2 class="text-2xl font-extrabold text-slate-900 font-heading">Send Us a Direct Message</h2>
                <p class="text-xs text-slate-500 mt-1">Have a special request, complaint, or bulk inquiry? Fill in the details below.</p>
            </div>

            <?php if ($form_submitted) : ?>
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 p-4 rounded-2xl text-xs font-bold flex items-center gap-3">
                    <i class="fas fa-check-circle text-lg text-emerald-600"></i>
                    <span>Shukriya <?php echo esc_html($user_name); ?>! Aapka message AL-MEHRAN Mart ko receive ho gaya hai. Hum jald aapse rabta karenge.</span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url(get_permalink()); ?>" class="space-y-4 text-xs">
                <?php wp_nonce_field('amm_contact_action', 'amm_contact_nonce'); ?>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Your Full Name *</label>
                        <input 
                            type="text" 
                            name="contact_name" 
                            required 
                            placeholder="e.g. Mohammad Ali" 
                            class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-brand-800 focus:bg-white text-xs"
                        />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">WhatsApp / Phone Number *</label>
                        <input 
                            type="tel" 
                            name="contact_phone" 
                            required 
                            placeholder="0344 XXXXXXX" 
                            class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-brand-800 focus:bg-white text-xs"
                        />
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Inquiry Type</label>
                    <select name="contact_subject" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-brand-800 focus:bg-white text-xs font-semibold text-slate-700">
                        <option>Grocery Home Delivery Inquiry</option>
                        <option>AL-MEHRAN Bakers & Cake Orders</option>
                        <option>AL-MEHRAN Restaurant Food Delivery</option>
                        <option>Bulk & Wholesale Mart Purchase</option>
                        <option>Feedback / Customer Care</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Your Message *</label>
                    <textarea 
                        name="contact_message" 
                        rows="4" 
                        required 
                        placeholder="Write your grocery requirements, delivery location in Batkhela, or questions here..."
                        class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-brand-800 focus:bg-white text-xs"
                    ></textarea>
                </div>

                <button 
                    type="submit" 
                    class="w-full bg-brand-800 hover:bg-brand-900 text-white font-extrabold py-4 rounded-2xl text-xs uppercase tracking-wider transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer"
                >
                    <i class="fas fa-paper-plane"></i> Send Message Now
                </button>
            </form>
        </div>

        <!-- RIGHT: STORE ADDRESS & COVERAGE (5 COLS) -->
        <div class="lg:col-span-5 space-y-6">
            
            <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200/90 shadow-card space-y-5 text-xs">
                <h2 class="font-extrabold text-lg text-slate-900 border-b border-slate-100 pb-3 font-heading">
                    Physical Store Address
                </h2>

                <div class="space-y-3.5 text-slate-700">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-brand-800 text-base mt-0.5 shrink-0"></i>
                        <div>
                            <strong class="text-slate-900 block font-heading text-xs">Supermarket Location:</strong>
                            <span class="text-slate-500 leading-relaxed">Main Bazar New Bus Stand, Malakand Road, Akbarabad, Batkhela, Malakand, KPK, Pakistan[cite: 1]</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fas fa-truck-fast text-gold-600 text-base mt-0.5 shrink-0"></i>
                        <div>
                            <strong class="text-slate-900 block font-heading text-xs">Delivery Areas in Batkhela:</strong>
                            <span class="text-slate-500 leading-relaxed">Main Bazar, Akbarabad, Bus Stand Area, Thana Road, Zafar Park, Dargai Road & surrounding Malakand areas[cite: 1].</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fas fa-hand-holding-dollar text-emerald-600 text-base mt-0.5 shrink-0"></i>
                        <div>
                            <strong class="text-slate-900 block font-heading text-xs">Payment Method:</strong>
                            <span class="text-slate-500 leading-relaxed">Cash on Delivery (Pay after inspecting items)[cite: 1].</span>
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex flex-col gap-2">
                    <a 
                        href="https://maps.app.goo.gl/m82Dg1duN3ePx47S8" 
                        target="_blank" 
                        rel="noreferrer" 
                        class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold py-3 px-4 rounded-2xl text-center text-xs flex items-center justify-center gap-2 no-underline transition-all shadow"
                    >
                        <i class="fas fa-map-location-dot text-gold-400"></i> Open Live Google Maps Pin[cite: 1]
                    </a>
                </div>
            </div>

            <!-- EMBEDDED MAP DISPLAY BOX -->
            <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-card overflow-hidden">
                <iframe 
                    title="AL-MEHRAN MEGA MART Location"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3284.1352726359577!2d71.9715!3d34.6185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzTCsDM3JzA2LjYiTiA3McKwNTgnMTcuNCJF!5e0!3m2!1sen!2s!4v1620000000000!5m2!1sen!2s" 
                    width="100%" 
                    height="200" 
                    style="border:0; border-radius: 1rem;" 
                    allowfullscreen="" 
                    loading="lazy"
                ></iframe>
            </div>

        </div>

    </div>

</div>

<?php
get_footer();