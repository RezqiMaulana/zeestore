 <!-- NAVBAR -->
    <nav class="navbar">

    <!-- LEFT -->
    <div class="nav-left">
        <img src="<?php echo e(asset('assets/logo.png')); ?>" class="logo">
    </div>

    <!-- CENTER -->
    <ul class="nav-links" id="navLinks">
        <li><a href="#home">Home</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#pricing">Price List</a></li>
        <li><a href="#testimonial">Testimoni</a></li>
    </ul>

    <!-- RIGHT -->
    <div class="nav-right">
        <?php if(Auth::check()): ?>

<form action="/logout" method="POST">

    <?php echo csrf_field(); ?>

    <button class="discord-btn desktop-discord">
        Logout
    </button>

</form>

<?php else: ?>

<div style="display:flex; gap:10px;">

    <a href="/register" class="discord-btn desktop-discord">
        Register
    </a>

</div>

<?php endif; ?>

        <div class="menu-toggle" id="menuToggle">
            ☰
        </div>
    </div>

</nav><?php /**PATH C:\zee_store\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>