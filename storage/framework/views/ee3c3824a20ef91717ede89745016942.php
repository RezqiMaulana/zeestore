

<?php $__env->startSection('content'); ?>

<!-- HERO SECTION -->
<section class="hero" id="home">

    <!-- CLOUD -->
    <img
        src="<?php echo e(asset('assets/clouds1.png')); ?>"
        class="cloud cloud1"
    >

    <img
        src="<?php echo e(asset('assets/clouds2.png')); ?>"
        class="cloud cloud2"
    >

    <!-- HERO CONTENT -->
    <div class="hero-content">

        <h2>
            <?php echo e($banner->title ?? 'ZEESTORE'); ?>

        </h2>

        <p>
            <?php echo e($banner->subtitle ?? 'Trusted Gaming Store Services'); ?>

        </p>

          <button>

<?php if(Auth::check()): ?>

    <a href="/order">

        <?php echo e($banner->button_text ?? 'ORDER NOW'); ?>


    </a>

<?php else: ?>

    <a
        href="#"
        onclick="showLoginPopup()"
    >

        <?php echo e($banner->button_text ?? 'ORDER NOW'); ?>


    </a>

<?php endif; ?>

</button>

    </div>

</section>

<!-- SERVICES -->
<section class="services" id="services">

    <h2>OUR SERVICES</h2>

    <div class="service-grid">

        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="card">

           <img
             src="<?php echo e(asset('storage/' . $product->image)); ?>"
             alt="<?php echo e($product->name); ?>"
             onerror="this.src='https://placehold.co/600x400?text=No+Image'"
        >

            <div class="card-content">

                <h3><?php echo e($product->name); ?></h3>

                <p><?php echo e($product->description); ?></p>

                <a href="#">
                    VIEW SERVICE
                </a>

            </div>

        </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

</section>

<!-- PRICE SECTION -->
<section class="pricing" id="pricing">

    <h2>PRICE LIST</h2>

    <!-- TABS -->
    <div class="tabs">

        <button
            class="tab active"
            onclick="showCategory('blox')"
        >
            Blox Fruits
        </button>

        <button
            class="tab"
            onclick="showCategory('fish')"
        >
            Fish It
        </button>

        <button
            class="tab"
            onclick="showCategory('forge')"
        >
            The Forge
        </button>

        <button
            class="tab"
            onclick="showCategory('joki-ml')"
        >
            Joki ML
        </button>

    </div>

    <!-- BLOX -->
    <div class="price-container active" id="blox">

        <div class="price-card">
            <h3>LEVELING</h3>
            <p>Start From</p>
            <span>10K</span>
        </div>

        <div class="price-card">
            <h3>RAID</h3>
            <p>Fast Service</p>
            <span>15K</span>
        </div>

        <div class="price-card">
            <h3>FRUIT HUNT</h3>
            <p>Safe & Trusted</p>
            <span>20K</span>
        </div>

    </div>

    <!-- FISH -->
    <div class="price-container" id="fish">

        <div class="price-card">
            <h3>500K COIN</h3>
            <p>Coin Farming</p>
            <span>25K</span>
        </div>

        <div class="price-card">
            <h3>1M COIN</h3>
            <p>Fast AFK</p>
            <span>45K</span>
        </div>

        <div class="price-card">
            <h3>AFK SEHARIAN</h3>
            <p>24 Hours</p>
            <span>65K</span>
        </div>

    </div>

    <!-- FORGE -->
    <div class="price-container" id="forge">

        <div class="price-card">
            <h3>ARCANE</h3>
            <p>Pickaxe Service</p>
            <span>12K</span>
        </div>

        <div class="price-card">
            <h3>DEMONITE</h3>
            <p>Pickaxe Service</p>
            <span>27K</span>
        </div>

        <div class="price-card">
            <h3>PRISMATIC</h3>
            <p>Best Tier</p>
            <span>80K</span>
        </div>

    </div>

    <!-- JOKI ML -->
    <div class="price-container" id="joki-ml">

        <div class="price-card">
            <h3>Warrior-GrandMaster</h3>
            <p>Rank</p>
            <span>12K</span>
        </div>

        <div class="price-card">
            <h3>Epic-Legend</h3>
            <p>Rank</p>
            <span>50K</span>
        </div>

        <div class="price-card">
            <h3>Mytic?-MyticGlory-MyticImortal</h3>
            <p>Best Tier</p>
            <span>110K</span>
        </div>

    </div>

    <!-- PRICING CTA -->
    <div class="pricing-cta">

        <p>Want Full Price List & Fast Order?</p>

        <div class="pricing-buttons">

            <a
                href="https://discord.gg/9QA6EmaMJm"
                target="_blank"
            >
                JOIN DISCORD
            </a>

            <a
                href="https://wa.me/6289668874408"
                target="_blank"
            >
                CONTACT ADMIN
            </a>

        </div>

    </div>

</section>

<!-- WHY CHOOSE US -->
<section class="why">

    <h2>WHY CHOOSE US</h2>

    <div class="why-grid">

        <div class="why-card">

            <div class="icon">⚡</div>

            <h3>FAST PROCESS</h3>

            <p>
                Proses cepat dan responsive tanpa menunggu lama.
            </p>

        </div>

        <div class="why-card">

            <div class="icon">🔒</div>

            <h3>SAFE ACCOUNT</h3>

            <p>
                Akun aman dan privasi customer terjaga.
            </p>

        </div>

        <div class="why-card">

            <div class="icon">💎</div>

            <h3>TRUSTED SERVICE</h3>

            <p>
                Sudah dipercaya banyak customer dan repeat order.
            </p>

        </div>

        <div class="why-card">

            <div class="icon">🎧</div>

            <h3>24/7 SUPPORT</h3>

            <p>
                Customer support aktif membantu kapan saja.
            </p>

        </div>

    </div>

</section>

<!-- TESTIMONIAL -->
<section class="testimonial" id="testimonial">

    <h2>TESTIMONI</h2>

    <div class="testimonial-slider">

        <div class="testimonial-track">

            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="testimonial-card">

                <img
                    src="<?php echo e(asset('storage/' . $testimonial->image)); ?>"
                    alt="<?php echo e($testimonial->name); ?>"
                >

            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <!-- DUPLIKAT AUTO LOOP -->
            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="testimonial-card">

                <img
                    src="<?php echo e(asset('storage/' . $testimonial->image)); ?>"
                    alt="<?php echo e($testimonial->name); ?>"
                >

            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="footer">

    <div class="footer-container">

        <div class="footer-brand">

            <h2>ZEESTORE</h2>

            <p>
                Trusted Roblox Services Store.
                Fast, Secure, Trusted.
            </p>

        </div>

        <div class="footer-links">

            <h3>Navigation</h3>

            <a href="#home">Home</a>

            <a href="#services">Services</a>

            <a href="#pricing">Pricing</a>

            <a href="#testimonial">Testimoni</a>

        </div>

        <div class="footer-social">

            <h3>Community</h3>

            <a href="https://discord.gg/9QA6EmaMJm">
                Discord
            </a>

            <a href="https://www.tiktok.com/@zeestore93?_r=1&_t=ZS-96X8WUawzpN">
                TikTok
            </a>

            <a href="https://wa.me/6289668874408">
                WhatsApp
            </a>

        </div>

    </div>

    <div class="footer-bottom">
        © 2026 ZEESTORE • All Rights Reserved
    </div>

</footer>

<?php $__env->stopSection(); ?>

<!-- LOGIN REQUIRED POPUP -->

<div class="login-popup" id="loginPopup">

    <div class="popup-card">

        <h2>
            LOGIN REQUIRED
        </h2>

        <p>
            Kamu harus login atau daftar terlebih dahulu sebelum melakukan order.
        </p>

        <div class="popup-buttons">

            <a href="/login">
                Login
            </a>

            <a href="/register">
                Register
            </a>

        </div>

        <button
            class="close-popup"
            onclick="closeLoginPopup()"
        >
            Close
        </button>

    </div>

</div>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\zee_store\resources\views/user/home.blade.php ENDPATH**/ ?>