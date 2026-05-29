<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ZEESTORE • Orders Admin</title>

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

/* HEADER */

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
gap:20px;
flex-wrap:wrap;
}

.topbar h1{
font-size:38px;
color:#67e8f9;
}

.dashboard-btn{
padding:14px 24px;
background:#67e8f9;
color:#08111f;
text-decoration:none;
font-weight:bold;
border-radius:14px;
transition:0.3s;
box-shadow:0 0 20px rgba(103,232,249,0.4);
}

.dashboard-btn:hover{
transform:translateY(-3px);
box-shadow:0 0 30px rgba(103,232,249,0.7);
}

/* TABLE CONTAINER */

.table-container{
background:#101b2e;
border-radius:28px;
padding:25px;
overflow-x:auto;
border:1px solid rgba(255,255,255,0.05);
box-shadow:
0 0 30px rgba(0,0,0,0.3);
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
min-width:1000px;
}

thead{
background:#0f172a;
}

th{
padding:22px;
text-align:left;
font-size:20px;
color:#67e8f9;
font-weight:700;
border-bottom:1px solid rgba(255,255,255,0.08);
}

td{
padding:20px;
border-bottom:1px solid rgba(255,255,255,0.05);
font-size:18px;
vertical-align:middle;
}

tr{
transition:0.3s;
}

tbody tr:hover{
background:rgba(103,232,249,0.05);
}

/* STATUS */

.status{
padding:10px 18px;
border-radius:50px;
font-size:13px;
font-weight:bold;
display:inline-block;
}

/* PENDING */

.pending{
background:#3b2f12;
color:#facc15;
}

/* PROCESSING */

.processing{
background:#172554;
color:#60a5fa;
}

/* COMPLETED */

.success{
background:#0f5132;
color:#4ade80;
}

/* CANCELLED */

.cancelled{
background:#4b1d1d;
color:#f87171;
}

/* ACTION BUTTONS */

.action-group{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.edit-btn{
padding:10px 18px;
background:#67e8f9;
color:#08111f;
text-decoration:none;
font-weight:bold;
border-radius:12px;
transition:0.3s;
}

.edit-btn:hover{
transform:translateY(-2px);
}

.delete-btn{
padding:10px 18px;
background:#ef4444;
color:white;
border:none;
border-radius:12px;
cursor:pointer;
font-weight:bold;
transition:0.3s;
}

.delete-btn:hover{
background:#dc2626;
transform:translateY(-2px);
}

/* EMPTY */

.empty{
padding:50px;
text-align:center;
font-size:18px;
opacity:0.7;
}

/* RESPONSIVE */

@media(max-width:768px){

body{
padding:20px;
}

.topbar h1{
font-size:28px;
}

.table-container{
padding:15px;
}

th, td{
padding:16px;
font-size:14px;
}

.dashboard-btn{
width:100%;
text-align:center;
}

}

</style>

</head>

<body>

<!-- TOPBAR -->

<div class="topbar">

<h1>
ORDERS PANEL
</h1>

<a href="/admin" class="dashboard-btn">
← Dashboard
</a>

</div>

<!-- TABLE -->

<div class="table-container">

<table>

<thead>

<tr>

<th>Customer</th>

<th>WhatsApp</th>

<th>Game Username</th>

<th>Product</th>

<th>Price</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

@if($orders->count() > 0)

@foreach($orders as $order)

<tr>

<td>
{{ $order->customer_name }}
</td>

<td>
{{ $order->whatsapp }}
</td>

<td>
{{ $order->game_username }}
</td>

<td>
{{ $order->product_name }}
</td>

<td>
Rp {{ number_format($order->price) }}
</td>

<td>

@if($order->status == 'Pending')

<span class="status pending">
Pending
</span>

@elseif($order->status == 'Processing')

<span class="status processing">
Processing
</span>

@elseif($order->status == 'Completed')

<span class="status success">
Completed
</span>

@elseif($order->status == 'Cancelled')

<span class="status cancelled">
Cancelled
</span>

@endif

</td>

<td>

<div class="action-group">

<a
href="/admin/orders/{{ $order->id }}/edit"
class="edit-btn"
>
Edit
</a>

<form
action="/admin/orders/{{ $order->id }}"
method="POST"
onsubmit="return confirm('Delete this order?')"
>

@csrf
@method('DELETE')

<button class="delete-btn">
Delete
</button>

</form>

</div>

</td>

</tr>

@endforeach

@else

<tr>

<td colspan="7">

<div class="empty">

No orders yet.

</div>

</td>

</tr>

@endif

</tbody>

</table>

</div>

</body>
</html>