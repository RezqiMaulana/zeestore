<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Banners</title>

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
grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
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
aspect-ratio:16/9;
overflow:hidden;
}

.image-wrapper img{
width:100%;
height:100%;
object-fit:cover;
display:block;
}

.content{
padding:24px;
}

.content h2{
margin-bottom:25px;
font-size:28px;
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

.delete-btn{
background:#ff4d6d;
color:white;
}

.empty{
padding:80px 20px;
text-align:center;
background:#101b2e;
border-radius:24px;
}

</style>

</head>

<body>

<div class="topbar">

<div class="title">

<h1>BANNERS</h1>

<p>
Manage homepage banners and hero images.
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
href="/admin/banners/create"
class="btn add-btn"
>
+ Add Banner
</a>

</div>

</div>

@if($banners->count())

<div class="grid">

@foreach($banners as $banner)

<div class="card">

<div class="image-wrapper">

<img
src="{{ asset('storage/' . $banner->image) }}"
>

</div>

<div class="content">

<h2>{{ $banner->title }}</h2>

<div class="card-actions">

<a
href="/admin/banners/{{ $banner->id }}/edit"
class="edit-btn"
>
Edit
</a>

<form
action="/admin/banners/{{ $banner->id }}"
method="POST"
style="flex:1;"
>

@csrf
@method('DELETE')

<button
class="delete-btn"
onclick="return confirm('Delete banner?')"
>
Delete
</button>

</form>

</div>

</div>

</div>

@endforeach

</div>

@else

<div class="empty">

<h2>No Banners Yet</h2>

</div>

@endif

</body>

</html>