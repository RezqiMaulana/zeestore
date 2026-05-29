<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Banner</title>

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
aspect-ratio:16/9;
object-fit:cover;
}

</style>

</head>

<body>

<div class="container">

<h1 style="margin-bottom:30px;color:#67e8f9;">
EDIT BANNER
</h1>

<div class="card">

<form
action="/admin/banners/{{ $banner->id }}"
method="POST"
enctype="multipart/form-data"
>

@csrf
@method('PUT')

<label>Banner Title</label>

<input
type="text"
name="title"
value="{{ $banner->title }}"
>

<label>Banner Subtitle</label>

<input
type="text"
name="subtitle"
value="{{ $banner->subtitle }}"
>

<label>Button Text</label>

<input
type="text"
name="button_text"
value="{{ $banner->button_text }}"
>

<label>Current Banner</label>

<img
src="{{ asset('storage/' . $banner->image) }}"
class="preview"
id="preview"
>

<label>Change Banner</label>

<input
type="file"
name="image"
id="imageInput"
>

<button>
UPDATE BANNER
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

}

});

</script>

</body>

</html>