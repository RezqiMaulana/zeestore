<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ZEESTORE USERS</title>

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
padding:40px;
}

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
flex-wrap:wrap;
gap:20px;
}

.topbar h1{
font-size:38px;
color:#67e8f9;
}

.back-btn{
padding:14px 24px;
background:#67e8f9;
color:#08111f;
text-decoration:none;
font-weight:bold;
border-radius:14px;
transition:.3s;
}

.back-btn:hover{
transform:translateY(-3px);
box-shadow:0 0 20px rgba(103,232,249,.4);
}

.table-container{
background:#101b2e;
padding:25px;
border-radius:28px;
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
}

th{
padding:20px;
text-align:left;
color:#67e8f9;
border-bottom:1px solid rgba(255,255,255,.08);
font-size:16px;
}

td{
padding:20px;
border-bottom:1px solid rgba(255,255,255,.05);
}

.role-select{
padding:12px 16px;
border:none;
border-radius:12px;
background:#08111f;
color:white;
outline:none;
font-weight:bold;
}

.save-btn{
padding:10px 18px;
border:none;
border-radius:12px;
background:#22c55e;
color:white;
font-weight:bold;
cursor:pointer;
transition:.3s;
}

.save-btn:hover{
background:#16a34a;
}

.delete-btn{
padding:10px 18px;
border:none;
border-radius:12px;
background:#ef4444;
color:white;
font-weight:bold;
cursor:pointer;
transition:.3s;
}

.delete-btn:hover{
background:#dc2626;
}

.action-group{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.empty{
padding:40px;
text-align:center;
opacity:.7;
}

.role-admin{
color:#67e8f9;
font-weight:bold;
}

.role-user{
color:#cbd5e1;
font-weight:bold;
}

@media(max-width:768px){

body{
padding:20px;
}

.topbar h1{
font-size:28px;
}

table{
min-width:900px;
}

}

</style>

</head>

<body>

<div class="topbar">

<h1>USERS PANEL</h1>

<a href="/admin" class="back-btn">
← Dashboard
</a>

</div>

<div class="table-container">

<table>

<thead>

<tr>

<th>ID</th>

<th>Username</th>

<th>Current Role</th>

<th>Change Role</th>

<th>Created</th>

<th>Action</th>

</tr>

</thead>

<tbody>

@if($users->count() > 0)

@foreach($users as $user)

<tr>

<td>
{{ $user->id }}
</td>

<td>
{{ $user->username }}
</td>

<td>

@if($user->role == 'admin')

<span class="role-admin">
ADMIN
</span>

@else

<span class="role-user">
USER
</span>

@endif

</td>

<td>

<form
action="/admin/users/{{ $user->id }}/role"
method="POST"
>

@csrf
@method('PUT')

<select
name="role"
class="role-select"
>

<option
value="user"
{{ $user->role == 'user' ? 'selected' : '' }}
>
User
</option>

<option
value="admin"
{{ $user->role == 'admin' ? 'selected' : '' }}
>
Admin
</option>

</select>

<button class="save-btn">
Save
</button>

</form>

</td>

<td>
{{ $user->created_at }}
</td>

<td>

<form
action="/admin/users/{{ $user->id }}"
method="POST"
onsubmit="return confirm('Delete this user?')"
>

@csrf
@method('DELETE')

<button class="delete-btn">
Delete
</button>

</form>

</td>

</tr>

@endforeach

@else

<tr>

<td colspan="6">

<div class="empty">

No users registered.

</div>

</td>

</tr>

@endif

</tbody>

</table>

</div>

</body>

</html>