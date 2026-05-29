<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ZEESTORE LOGIN</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{
background:#08111f;
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
padding:20px;
color:white;
overflow:hidden;
position:relative;
}

/* BACKGROUND GLOW */

body::before{
content:'';
position:absolute;
width:500px;
height:500px;
background:#67e8f9;
filter:blur(180px);
opacity:0.08;
top:-150px;
right:-150px;
border-radius:50%;
}

body::after{
content:'';
position:absolute;
width:400px;
height:400px;
background:#2563eb;
filter:blur(160px);
opacity:0.08;
bottom:-150px;
left:-150px;
border-radius:50%;
}

/* WRAPPER */

.wrapper{
width:100%;
max-width:430px;
position:relative;
z-index:10;
}

/* BACK BUTTON */

.back-btn{
display:inline-flex;
align-items:center;
gap:8px;
padding:12px 18px;
background:#18253d;
color:#67e8f9;
text-decoration:none;
border-radius:14px;
font-size:14px;
font-weight:bold;
margin-bottom:20px;
transition:0.3s;
}

.back-btn:hover{
background:#22304d;
transform:translateY(-2px);
}

/* CARD */

.card{
background:#101b2e;
padding:40px 35px;
border-radius:30px;
border:1px solid rgba(255,255,255,0.05);
box-shadow:
0 0 40px rgba(0,0,0,0.4);
}

/* TITLE */

.title{
margin-bottom:30px;
}

.title h1{
font-size:38px;
color:#67e8f9;
margin-bottom:10px;
}

.title p{
color:#94a3b8;
font-size:15px;
line-height:1.6;
}

/* ERROR */

.error{
background:#7f1d1d;
padding:16px;
margin-bottom:20px;
border-radius:16px;
font-size:14px;
border:1px solid rgba(255,255,255,0.05);
}

/* FORM */

.form-group{
margin-bottom:20px;
}

label{
display:block;
margin-bottom:10px;
font-size:14px;
color:#cbd5e1;
}

input{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:#08111f;
color:white;
font-size:15px;
outline:none;
border:1px solid transparent;
transition:0.3s;
}

input:focus{
border:1px solid #67e8f9;
box-shadow:0 0 15px rgba(103,232,249,0.2);
}

/* BUTTON */

button{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:#67e8f9;
color:#08111f;
font-size:15px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
margin-top:10px;
}

button:hover{
transform:translateY(-3px);
box-shadow:0 0 25px rgba(103,232,249,0.35);
}

/* REGISTER */

.register{
margin-top:25px;
text-align:center;
font-size:14px;
color:#94a3b8;
}

.register a{
color:#67e8f9;
text-decoration:none;
font-weight:bold;
}

.register a:hover{
text-decoration:underline;
}

/* MOBILE */

@media(max-width:480px){

.card{
padding:30px 25px;
border-radius:24px;
}

.title h1{
font-size:30px;
}

}

</style>

</head>

<body>

<div class="wrapper">

<!-- BACK BUTTON DI LUAR FORM -->

<a
href="/"
class="back-btn"
>
← Back To Home
</a>

<div class="card">

<!-- TITLE -->

<div class="title">

<h1>
LOGIN
</h1>

<p>
Login terlebih dahulu untuk melakukan order layanan ZEESTORE.
</p>

</div>

<!-- ERROR -->

@if(session('error'))

<div class="error">

{{ session('error') }}

</div>

@endif

<!-- FORM -->

<form action="/login" method="POST">

@csrf

<div class="form-group">

<label>
Username
</label>

<input
type="text"
name="username"
placeholder="Masukkan username"
required
>

</div>

<div class="form-group">

<label>
Password
</label>

<input
type="password"
name="password"
placeholder="Masukkan password"
required
>

</div>

<button type="submit">

LOGIN ACCOUNT

</button>

</form>

<!-- REGISTER -->

<div class="register">

Belum punya akun?

<a href="/register">
Daftar Sekarang
</a>

</div>

</div>

</div>

</body>
</html>