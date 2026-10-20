<?php
/**
 * AL-MEHRAN MEGA MART - Dedicated Homepage Top Slider
 * File: template-parts/home-slider.php
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Fetch Dynamic Slider Slides from Customizer
$amm_slides = array();
for ($i = 1; $i <= 4; $i++) {
    $img  = get_theme_mod("amm_slide_{$i}_img", '');
    $link = get_theme_mod("amm_slide_{$i}_link", '');
    if (!empty($img)) {
        $amm_slides[] = array(
            'img'  => $img,
            'link' => $link
        );
    }
}

// 2. Fallback to single banner if no slider image is configured
if (empty($amm_slides)) {
    $fallback_img  = get_theme_mod('amm_home_banner_img', '');
    $fallback_link = get_theme_mod('amm_home_banner_link', '');
    if (!empty($fallback_img)) {
        $amm_slides[] = array(
            'img'  => $fallback_img,
            'link' => $fallback_link
        );
    }
}

// Return early if no banners exist
if (empty($amm_slides)) {
    return;
}
?>

<!-- =========================================================
     AL-MEHRAN PRO HOMEPAGE TOP CAROUSEL SLIDER
========================================================= -->
<style>
.amm-slider-section {
    width: 100%;
    max-width: 80rem;
    margin: 1.5rem auto 0.5rem;
    padding: 0 1rem;
}

.amm-slider-wrapper {
    position: relative;
    border-radius: 1.5rem;
    overflow: hidden;
    background: #0f172a;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 8px 10px -6px rgba(15, 23, 42, 0.08);
}

.amm-slider-track {
    display: flex;
    transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
    width: 100%;
}

.amm-slider-item {
    min-width: 100%;
    display: block;
    position: relative;
    text-decoration: none;
}

.amm-slider-item img {
    width: 100%;
    height: auto;
    max-height: 420px;
    object-fit: cover;
    display: block;
}

/* Nav Buttons */
.amm-slider-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}

.amm-slider-nav-btn:hover {
    background: #881337;
    border-color: #881337;
    color: #facc15;
    transform: translateY(-50%) scale(1.08);
}

.amm-slider-prev { left: 16px; }
.amm-slider-next { right: 16px; }

/* Pagination Dots */
.amm-slider-pagination {
    position: absolute;
    bottom: 14px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
    padding: 6px 12px;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.amm-slider-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.45);
    cursor: pointer;
    transition: all 0.3s ease;
}

.amm-slider-dot.active {
    background: #facc15;
    width: 24px;
    border-radius: 12px;
}

@media (max-width: 640px) {
    .amm-slider-nav-btn {
        width: 34px;
        height: 34px;
    }
    .amm-slider-prev { left: 8px; }
    .amm-slider-next { right: 8px; }
}
</style>

<section class="amm-slider-section">
    <div class="amm-slider-wrapper" id="ammDedicatedSlider">
        <div class="amm-slider-track" id="ammSliderTrack">
            <?php foreach ($amm_slides as $index => $slide) : ?>
                <a href="<?php echo !empty($slide['link']) ? esc_url($slide['link']) : '#'; ?>" class="amm-slider-item">
                    <img src="<?php echo esc_url($slide['img']); ?>" alt="Banner Slide <?php echo $index + 1; ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>" />
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (count($amm_slides) > 1) : ?>
            <button type="button" class="amm-slider-nav-btn amm-slider-prev" id="ammSliderPrev" aria-label="Previous Slide">
                <i class="fas fa-chevron-left text-xs sm:text-sm"></i>
            </button>
            <button type="button" class="amm-slider-nav-btn amm-slider-next" id="ammSliderNext" aria-label="Next Slide">
                <i class="fas fa-chevron-right text-xs sm:text-sm"></i>
            </button>
            <div class="amm-slider-pagination" id="ammSliderDots">
                <?php for ($d = 0; $d < count($amm_slides); $d++) : ?>
                    <div class="amm-slider-dot <?php echo $d === 0 ? 'active' : ''; ?>" data-slide="<?php echo $d; ?>"></div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
(function() {
    const track = document.getElementById('ammSliderTrack');
    if (!track) return;

    const slides = track.querySelectorAll('.amm-slider-item');
    const prevBtn = document.getElementById('ammSliderPrev');
    const nextBtn = document.getElementById('ammSliderNext');
    const dots = document.querySelectorAll('#ammSliderDots .amm-slider-dot');
    const total = slides.length;
    let current = 0;
    let timer = null;

    if (total <= 1) return;

    function goTo(idx) {
        current = (idx + total) % total;
        track.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === current);
        });
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    function startAuto() {
        stopAuto();
        timer = setInterval(next, 4500);
    }

    function stopAuto() {
        if (timer) clearInterval(timer);
    }

    if (nextBtn) nextBtn.addEventListener('click', () => { next(); startAuto(); });
    if (prevBtn) prevBtn.addEventListener('click', () => { prev(); startAuto(); });

    dots.forEach((dot) => {
        dot.addEventListener('click', function() {
            const idx = parseInt(this.getAttribute('data-slide'), 10);
            goTo(idx);
            startAuto();
        });
    });

    const container = document.getElementById('ammDedicatedSlider');
    if (container) {
        container.addEventListener('mouseenter', stopAuto);
        container.addEventListener('mouseleave', startAuto);

        let startX = 0;
        let endX = 0;
        container.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            stopAuto();
        }, { passive: true });

        container.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].clientX;
            if (startX - endX > 40) next();
            else if (endX - startX > 40) prev();
            startAuto();
        }, { passive: true });
    }

    startAuto();
})();
</script>