<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Testimonial</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
background:#08111f;
color:white;
font-family:Arial, sans-serif;
padding:30px;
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
border:1px solid rgba(255,255,255,0.05);
box-shadow:
0 0 30px rgba(0,0,0,0.3);
}

/* FORM */

label{
display:block;
margin-bottom:10px;
font-weight:bold;
color:#67e8f9;
}

input,
textarea{
width:100%;
padding:18px;
margin-bottom:25px;
border:none;
border-radius:16px;
background:#08111f;
color:white;
font-size:15px;
outline:none;
transition:0.3s;
border:1px solid transparent;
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
border-radius:18px;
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

/* PREVIEW */

.preview{
width:100%;
max-height:400px;
object-fit:cover;
border-radius:20px;
margin-bottom:20px;
display:none;
border:2px solid rgba(255,255,255,0.05);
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
ADD TESTIMONIAL
</h1>

<a href="/admin/testimonials" class="back-btn">
← Back
</a>

</div>

<!-- CARD -->

<div class="card">

<form
action="/admin/testimonials"
method="POST"
enctype="multipart/form-data"
>

<?php echo csrf_field(); ?>

<label>Name</label>

<input
type="text"
name="name"
placeholder="Customer Name"
required
>

<label>Message</label>

<textarea
name="message"
placeholder="Customer testimonial..."
required
></textarea>

<label>Image</label>

<input
type="file"
name="image"
id="imageInput"
required
>

<img
id="preview"
class="preview"
>

<button type="submit">
SAVE TESTIMONIAL
</button>

</form>

</div>

</div>

<script>

const imageInput = document.getElementById('imageInput');

const preview = document.getElementById('preview');

imageInput.addEventListener('change', function(e){

const file = e.target.files[0];

if(file){

preview.src = URL.createObjectURL(file);

preview.style.display = 'block';

}

});

</script>

</body>

</html><?php /**PATH C:\zee_store\resources\views/admin/testimonials/create.blade.php ENDPATH**/ ?>