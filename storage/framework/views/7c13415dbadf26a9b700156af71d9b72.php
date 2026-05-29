<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZEESTORE</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">

</head>

<body>

    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldContent('content'); ?>

    <script src="<?php echo e(asset('js/script.js')); ?>"></script>

</body>
</html><?php /**PATH C:\zee_store\resources\views/layouts/app.blade.php ENDPATH**/ ?>