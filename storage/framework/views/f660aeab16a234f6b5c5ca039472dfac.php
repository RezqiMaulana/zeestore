<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZEESTORE PRODUCTS</title>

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
            gap:20px;
            margin-bottom:40px;
            flex-wrap:wrap;
        }

        h1{
            color:#67e8f9;
            font-size:38px;
        }

        .top-actions{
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

        .add-btn{
            background:#67e8f9;
            color:#08111f;
        }

        .dashboard-btn{
            background:#1a2740;
            color:white;
        }

        .btn:hover{
            transform:translateY(-3px);
            box-shadow:0 0 25px rgba(103,232,249,.4);
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
            gap:30px;
        }

        .card{
            background:#101b2e;
            border-radius:26px;
            overflow:hidden;
            border:1px solid rgba(255,255,255,.05);
            transition:.3s;
            display:flex;
            flex-direction:column;
        }

        .card:hover{
            transform:translateY(-5px);
            box-shadow:0 0 30px rgba(103,232,249,.15);
        }

        .image-wrapper{
    width:100%;
    aspect-ratio:16/9;

    overflow:hidden;

    background:#0b1424;

    border-bottom:1px solid rgba(255,255,255,.05);
}

.image-wrapper img{
    width:100%;
    height:100%;

    object-fit:cover;
    object-position:center;

    display:block;

    transition:.4s;
}

.card:hover .image-wrapper img{
    transform:scale(1.05);
}

        .card-content{
            padding:24px;
            display:flex;
            flex-direction:column;
            flex:1;
        }

        .category{
            display:inline-block;
            width:max-content;
            padding:8px 16px;
            border-radius:50px;
            background:#18253d;
            color:#67e8f9;
            font-size:13px;
            margin-bottom:18px;
        }

        .product-title{
            font-size:28px;
            margin-bottom:15px;
            line-height:1.2;
        }

        .description{
            color:#b8c4db;
            line-height:1.7;
            margin-bottom:25px;
            flex:1;
        }

        .price{
            font-size:30px;
            color:#67e8f9;
            font-weight:bold;
            margin-bottom:25px;
        }

        .actions{
            display:flex;
            gap:12px;
        }

        .edit-btn{
            flex:1;
            background:#67e8f9;
            color:#08111f;
            border:none;
            padding:14px;
            border-radius:16px;
            text-decoration:none;
            font-weight:bold;
            text-align:center;
            transition:.3s;
        }

        .edit-btn:hover{
            box-shadow:0 0 20px #67e8f9;
        }

        .delete-form{
            flex:1;
        }

        .delete-btn{
            width:100%;
            border:none;
            padding:14px;
            border-radius:16px;
            background:#ff4d6d;
            color:white;
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
        }

        .delete-btn:hover{
            background:#ff3358;
            box-shadow:0 0 20px rgba(255,77,109,.4);
        }

        .empty{
            text-align:center;
            padding:80px 20px;
            background:#101b2e;
            border-radius:24px;
            color:#b8c4db;
        }

        @media(max-width:768px){

            body{
                padding:20px;
            }

            h1{
                font-size:30px;
            }

            .grid{
                grid-template-columns:1fr;
            }

            .actions{
                flex-direction:column;
            }

           

        }

    </style>

</head>

<body>

    <div class="topbar">

        <h1>PRODUCTS MANAGEMENT</h1>

        <div class="top-actions">

            <a
                href="/admin"
                class="btn dashboard-btn"
            >
                Dashboard
            </a>

            <a
                href="/admin/products/create"
                class="btn add-btn"
            >
                + Add Product
            </a>

        </div>

    </div>

    <?php if($products->count()): ?>

    <div class="grid">

        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="card">

            <div class="image-wrapper">

                <img
                    src="<?php echo e(asset('storage/' . $product->image)); ?>"
                    alt="<?php echo e($product->name); ?>"
                    onerror="this.src='https://placehold.co/600x400?text=No+Image'"
            >

            </div>

            <div class="card-content">

                <span class="category">
                    <?php echo e($product->category); ?>

                </span>

                <h2 class="product-title">
                    <?php echo e($product->name); ?>

                </h2>

                <p class="description">
                    <?php echo e($product->description); ?>

                </p>

                <div class="price">
                    Rp <?php echo e(number_format($product->price)); ?>

                </div>

                <div class="actions">

                    <a
                        href="/admin/products/<?php echo e($product->id); ?>/edit"
                        class="edit-btn"
                    >
                        Edit Product
                    </a>

                    <form
                        action="/admin/products/<?php echo e($product->id); ?>"
                        method="POST"
                        class="delete-form"
                    >

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <button
                            type="submit"
                            class="delete-btn"
                            onclick="return confirm('Delete this product?')"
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

        <h2>No Products Yet</h2>

        <br>

        <p>
            Start adding products to ZEESTORE.
        </p>

    </div>

    <?php endif; ?>

</body>

</html><?php /**PATH C:\zee_store\resources\views/admin/products/index.blade.php ENDPATH**/ ?>