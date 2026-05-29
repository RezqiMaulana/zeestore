<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Order</title>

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
font-size:38px;
color:#67e8f9;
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

/* INFO */

.info{
margin-bottom:25px;
padding:20px;
border-radius:18px;
background:#08111f;
border:1px solid rgba(255,255,255,0.05);
}

.info p{
margin-bottom:10px;
font-size:15px;
line-height:1.7;
}

.info span{
color:#67e8f9;
font-weight:bold;
}

/* SELECT */

label{
display:block;
margin-bottom:12px;
font-weight:bold;
color:#67e8f9;
}

select{
width:100%;
padding:18px;
border:none;
border-radius:16px;
margin-bottom:25px;
background:#08111f;
color:white;
font-size:15px;
outline:none;
border:1px solid transparent;
transition:0.3s;
}

select:focus{
border:1px solid #67e8f9;
box-shadow:0 0 15px rgba(103,232,249,0.2);
}

/* BUTTON */

button{
width:100%;
padding:18px;
background:#67e8f9;
color:#08111f;
border:none;
border-radius:18px;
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
UPDATE ORDER
</h1>

<a href="/admin/orders" class="back-btn">
← Back
</a>

</div>

<!-- CARD -->

<div class="card">

<!-- ORDER INFO -->

<div class="info">

<p>
<span>Customer:</span>
{{ $order->customer_name }}
</p>

<p>
<span>WhatsApp:</span>
{{ $order->whatsapp }}
</p>

<p>
<span>Game Username:</span>
{{ $order->game_username }}
</p>

<p>
<span>Product:</span>
{{ $order->product_name }}
</p>

<p>
<span>Price:</span>
Rp {{ number_format($order->price) }}
</p>

</div>

<!-- FORM -->

<form
action="/admin/orders/{{ $order->id }}"
method="POST"
>

@csrf
@method('PUT')

<label>Order Status</label>

<select name="status">

<option
value="Pending"
{{ $order->status == 'Pending' ? 'selected' : '' }}
>
Pending
</option>

<option
value="Processing"
{{ $order->status == 'Processing' ? 'selected' : '' }}
>
Processing
</option>

<option
value="Completed"
{{ $order->status == 'Completed' ? 'selected' : '' }}
>
Completed
</option>

<option
value="Cancelled"
{{ $order->status == 'Cancelled' ? 'selected' : '' }}
>
Cancelled
</option>

</select>

<button type="submit">

UPDATE STATUS

</button>

</form>

</div>

</div>

</body>

</html>