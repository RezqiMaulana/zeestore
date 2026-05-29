<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Banner</title>

<style>

body{
background:#08111f;
color:white;
font-family:Arial;
padding:30px;
}

.container{
max-width:700px;
margin:auto;
}

.card{
background:#101b2e;
padding:30px;
border-radius:24px;
}

input{
width:100%;
padding:18px;
margin-top:10px;
margin-bottom:25px;
border:none;
border-radius:16px;
background:#08111f;
color:white;
}

button{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:#67e8f9;
font-weight:bold;
cursor:pointer;
}

.preview{
width:100%;
border-radius:20px;
margin-bottom:20px;
display:none;
aspect-ratio:16/9;
object-fit:cover;
}

</style>

</head>

<body>

<div class="container">

<h1 style="margin-bottom:30px;color:#67e8f9;">
ADD BANNER
</h1>

<div class="card">

<form
action="/admin/banners"
method="POST"
enctype="multipart/form-data"
>

@csrf

<label>Banner Title</label>

<input
type="text"
name="title"
>

<label>Banner Subtitle</label>

<input
type="text"
name="subtitle"
>

<label>Button Text</label>

<input
type="text"
name="button_text"
>

<label>Banner Image</label>

<input
type="file"
name="image"
id="imageInput"
>

<img
id="preview"
class="preview"
>

<button>
SAVE BANNER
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

</html>