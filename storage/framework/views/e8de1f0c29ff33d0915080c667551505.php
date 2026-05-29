<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Testimonials</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#08111f;
color:white;
padding:30px;
}

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:40px;
flex-wrap:wrap;
gap:20px;
}

.title h1{
font-size:42px;
color:#67e8f9;
margin-bottom:10px;
}

.title p{
color:#9eb3d1;
}

.actions-top{
display:flex;
gap:15px;
flex-wrap:wrap;
}

.btn{
padding:14px 24px;
border-radius:50px;
text-decoration:none;
font-weight:bold;
transition:.3s;
display:inline-flex;
align-items:center;
justify-content:center;
}

.dashboard-btn{
background:#18253d;
color:white;
}

.add-btn{
background:#67e8f9;
color:#08111f;
}

.btn:hover{
transform:translateY(-3px);
box-shadow:0 0 20px rgba(103,232,249,.3);
}

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:30px;
}

.card{
background:#101b2e;
border-radius:24px;
overflow:hidden;
border:1px solid rgba(255,255,255,.05);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
box-shadow:0 0 25px rgba(103,232,249,.15);
}

.image-wrapper{
width:100%;
aspect-ratio:1/1;
overflow:hidden;
background:#0b1424;
}

.image-wrapper img{
width:100%;
height:100%;
object-fit:cover;
display:block;
transition:.4s;
}

.card:hover img{
transform:scale(1.05);
}

.content{
padding:24px;
}

.content h2{
margin-bottom:15px;
font-size:26px;
}

.content p{
color:#b8c4db;
line-height:1.7;
margin-bottom:25px;
}

.card-actions{
display:flex;
gap:12px;
}

.edit-btn,
.delete-btn{
flex:1;
padding:14px;
border:none;
border-radius:16px;
font-weight:bold;
cursor:pointer;
text-decoration:none;
text-align:center;
transition:.3s;
}

.edit-btn{
background:#67e8f9;
color:#08111f;
}

.edit-btn:hover{
box-shadow:0 0 20px rgba(103,232,249,.4);
}

.delete-btn{
background:#ff4d6d;
color:white;
}

.delete-btn:hover{
background:#ff3358;
box-shadow:0 0 20px rgba(255,77,109,.3);
}

.empty{
padding:80px 20px;
text-align:center;
background:#101b2e;
border-radius:24px;
color:#9eb3d1;
}

@media(max-width:768px){

body{
padding:20px;
}

.title h1{
font-size:32px;
}

.card-actions{
flex-direction:column;
}

}

</style>

</head>

<body>

<div class="topbar">

<div class="title">

<h1>TESTIMONIALS</h1>

<p>
Manage customer testimonials and proof images.
</p>

</div>

<div class="actions-top">

<a
href="/admin"
class="btn dashboard-btn"
>
Dashboard
</a>

<a
href="/admin/testimonials/create"
class="btn add-btn"
>
+ Add Testimonial
</a>

</div>

</div>

<?php if($testimonials->count()): ?>

<div class="grid">

<?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<div class="card">

<div class="image-wrapper">

<img
src="<?php echo e(asset('storage/' . $testimonial->image)); ?>"
alt="<?php echo e($testimonial->name); ?>"
>

</div>

<div class="content">

<h2><?php echo e($testimonial->name); ?></h2>

<p><?php echo e($testimonial->message); ?></p>

<div class="card-actions">

<a
href="/admin/testimonials/<?php echo e($testimonial->id); ?>/edit"
class="edit-btn"
>
Edit
</a>

<form
action="/admin/testimonials/<?php echo e($testimonial->id); ?>"
method="POST"
style="flex:1;"
>

<?php echo csrf_field(); ?>
<?php echo method_field('DELETE'); ?>

<button
class="delete-btn"
onclick="return confirm('Delete testimonial?')"
>
Delete
</button>

</form>

</div>

</div>

</div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>

<?php else: ?>

<div class="empty">

<h2>No Testimonials Yet</h2>

<br>

<p>
Start adding customer testimonials for ZEESTORE.
</p>

</div>

<?php endif; ?>

</body>

</html><?php /**PATH C:\zee_store\resources\views/admin/testimonials/index.blade.php ENDPATH**/ ?>