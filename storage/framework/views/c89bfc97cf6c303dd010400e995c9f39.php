<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZEESTORE ADMIN</title>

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
            min-height:100vh;
            padding:35px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:40px;
            flex-wrap:wrap;
        }

        .title h1{
            font-size:48px;
            color:#67e8f9;
            margin-bottom:10px;
        }

        .title p{
            color:#9eb3d1;
            font-size:16px;
        }

        .visit-btn{
            padding:15px 28px;
            background:#67e8f9;
            color:#08111f;
            text-decoration:none;
            border-radius:50px;
            font-weight:bold;
            transition:.3s;
        }

        .visit-btn:hover{
            transform:translateY(-4px);
            box-shadow:0 0 25px rgba(103,232,249,.4);
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
            margin-bottom:40px;
        }

        .stat-card{
            background:#101b2e;
            border-radius:26px;
            padding:30px;
            border:1px solid rgba(255,255,255,.05);
            transition:.3s;
        }

        .stat-card:hover{
            transform:translateY(-5px);
            box-shadow:0 0 25px rgba(103,232,249,.15);
        }

        .stat-card h3{
            color:#9eb3d1;
            margin-bottom:15px;
            font-size:18px;
        }

        .stat-card h2{
            font-size:42px;
            color:#67e8f9;
        }

        .menu-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:30px;
        }

        .menu-card{
            background:#101b2e;
            border-radius:28px;
            padding:35px;
            border:1px solid rgba(255,255,255,.05);
            transition:.3s;
            position:relative;
            overflow:hidden;
        }

        .menu-card:hover{
            transform:translateY(-6px);
            box-shadow:0 0 30px rgba(103,232,249,.15);
        }

        .menu-icon{
            width:70px;
            height:70px;
            border-radius:20px;
            background:#18253d;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:30px;
            margin-bottom:25px;
        }

        .menu-card h2{
            margin-bottom:15px;
            font-size:28px;
        }

        .menu-card p{
            color:#9eb3d1;
            line-height:1.7;
            margin-bottom:30px;
        }

        .menu-btn{
            display:inline-block;
            padding:14px 24px;
            border-radius:18px;
            background:#67e8f9;
            color:#08111f;
            text-decoration:none;
            font-weight:bold;
            transition:.3s;
        }

        .menu-btn:hover{
            box-shadow:0 0 25px rgba(103,232,249,.4);
        }

        .footer{
            margin-top:60px;
            text-align:center;
            color:#6f88ad;
            font-size:14px;
        }

        @media(max-width:768px){

            body{
                padding:20px;
            }

            .title h1{
                font-size:34px;
            }

            .menu-card{
                padding:28px;
            }

        }

    </style>

</head>

<body>

    <div class="topbar">

        <div class="title">

            <h1>ZEESTORE ADMIN PANEL</h1>

            <p>
                Manage products, testimonials, banners, and orders.
            </p>

        </div>

        <a
            href="/"
            class="visit-btn"
        >
            Visit Website
        </a>

    </div>

    <!-- STATS -->

    <div class="stats-grid">

        <div class="stat-card">

            <h3>Total Users</h3>

            <h2><?php echo e($users); ?></h2>

        </div>

        <div class="stat-card">

            <h3>Total Products</h3>

            <h2><?php echo e($products); ?></h2>

        </div>

        <div class="stat-card">

            <h3>Total Testimonials</h3>

            <h2><?php echo e($testimonials); ?></h2>

        </div>

        <div class="stat-card">

            <h3>Total Orders</h3>

            <h2><?php echo e($orders); ?></h2>

        </div>

    </div>

    <!-- MENU -->

    

    <div class="menu-grid">

    <!-- USERS -->

<div class="menu-card">

    <div class="menu-icon">
        👤
    </div>

    <h2>Users</h2>

    <p>
        View registered users and manage user accounts.
    </p>

    <a
        href="/admin/users"
        class="menu-btn"
    >
        Manage Users
    </a>

</div>

        <!-- PRODUCTS -->

        <div class="menu-card">

            <div class="menu-icon">
                🎮
            </div>

            <h2>Products</h2>

            <p>
                Add, edit, and manage all ZEESTORE gaming products.
            </p>

            <a
                href="/admin/products"
                class="menu-btn"
            >
                Manage Products
            </a>

        </div>

        <!-- TESTIMONIALS -->

        <div class="menu-card">

            <div class="menu-icon">
                ⭐
            </div>

            <h2>Testimonials</h2>

            <p>
                Manage customer testimonials and upload proof images.
            </p>

            <a
                href="/admin/testimonials"
                class="menu-btn"
            >
                Manage Testimonials
            </a>

        </div>

        <!-- ORDERS -->

        <div class="menu-card">

            <div class="menu-icon">
                📦
            </div>

            <h2>Orders</h2>

            <p>
                View customer orders and update transaction status.
            </p>

            <a
                href="/admin/orders"
                class="menu-btn"
            >
                Manage Orders
            </a>

        </div>

    </div>

    <div class="footer">

        © 2026 ZEESTORE ADMIN PANEL

    </div>

</body>

</html><?php /**PATH C:\zee_store\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>