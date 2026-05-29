<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ZEESTORE ORDER</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
background:#08111f;
font-family:Arial, sans-serif;
color:white;
padding:40px;
}

/* CONTAINER */

.container{
max-width:700px;
margin:auto;
}

/* TOPBAR */

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
gap:20px;
flex-wrap:wrap;
}

.topbar h1{
color:#67e8f9;
font-size:38px;
}

/* BACK BUTTON */

.back-btn{
padding:14px 24px;
background:#67e8f9;
color:#08111f;
text-decoration:none;
font-weight:bold;
border-radius:14px;
transition:0.3s;
box-shadow:0 0 20px rgba(103,232,249,0.4);
}

.back-btn:hover{
transform:translateY(-3px);
box-shadow:0 0 30px rgba(103,232,249,0.7);
}

/* CARD */

.card{
background:#101b2e;
padding:35px;
border-radius:28px;
box-shadow:
0 0 30px rgba(0,0,0,0.3);
border:1px solid rgba(255,255,255,0.05);
}

/* INPUT */

input,
textarea,
select{
width:100%;
padding:18px;
margin-bottom:20px;
border:none;
border-radius:16px;
background:#08111f;
color:white;
font-size:15px;
outline:none;
border:1px solid transparent;
transition:0.3s;
}

input:focus,
textarea:focus{
border:1px solid #67e8f9;
box-shadow:0 0 15px rgba(103,232,249,0.2);
}

textarea{
min-height:120px;
resize:none;
}

/* BUTTON */

button{
width:100%;
padding:18px;
border:none;
border-radius:16px;
background:#67e8f9;
color:#08111f;
font-weight:bold;
font-size:15px;
cursor:pointer;
transition:0.3s;
box-shadow:0 0 20px rgba(103,232,249,0.4);
}

button:hover{
transform:translateY(-3px);
box-shadow:0 0 30px rgba(103,232,249,0.7);
}

/* SUCCESS */

.success{
background:#0f5132;
padding:16px;
border-radius:14px;
margin-bottom:20px;
color:#4ade80;
font-weight:bold;
}

/* RESPONSIVE */

@media(max-width:768px){

body{
padding:20px;
}

.topbar h1{
font-size:28px;
}

.back-btn{
width:100%;
text-align:center;
}

.card{
padding:25px;
}

}

</style>

</head>

<body>

<div class="container">

<!-- TOPBAR -->

<div class="topbar">

<h1>
ORDER SERVICE
</h1>

<a href="/" class="back-btn">
← Back To Home
</a>

</div>

<?php if(session('success')): ?>

<div class="success">

<?php echo e(session('success')); ?>


</div>

<?php endif; ?>

<!-- CARD -->

<div class="card">

<form action="/order" method="POST">

<?php echo csrf_field(); ?>

<input
type="text"
name="customer_name"
placeholder="Your Name"
required
>

<input
type="text"
name="whatsapp"
placeholder="No. WhatsApp"
required
>

<input
type="text"
name="game_username"
placeholder="Username atau ID Game"
required
>

<!-- PRODUCT -->

<select
    name="product_name"
    required
>

    <option value="">
        -- Select Product --
    </option>

    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <option value="<?php echo e($product->name); ?>">

        <?php echo e($product->name); ?>


    </option>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</select>

<!-- PRICE -->

<input
    type="number"
    name="price"
    placeholder="Price"
    required
>

<textarea
name="notes"
placeholder="Notes"
></textarea>

<button type="submit">

SEND ORDER

</button>

</form>

</div>

</div>

<script>

const productSelect = document.getElementById('productSelect');

const priceInput = document.getElementById('priceInput');

productSelect.addEventListener('change', function(){

    const selected =
        this.options[this.selectedIndex];

    const price =
        selected.getAttribute('data-price');

    priceInput.value = price ?? '';

});

</script>

</body>

</html>

<?php /**PATH C:\zee_store\resources\views/user/order.blade.php ENDPATH**/ ?>