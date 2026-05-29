<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product</title>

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
            padding:40px 20px;
        }

        .container{
            width:100%;
            max-width:700px;
            margin:auto;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:35px;
            flex-wrap:wrap;
        }

        h1{
            font-size:42px;
            color:#67e8f9;
        }

        .back-btn{
            padding:14px 24px;
            border-radius:50px;
            background:#13203a;
            color:white;
            text-decoration:none;
            font-weight:bold;
            transition:.3s;
        }

        .back-btn:hover{
            transform:translateY(-3px);
            box-shadow:0 0 25px rgba(103,232,249,.25);
        }

        .form-card{
            background:#101b2e;
            border-radius:30px;
            padding:35px;
            border:1px solid rgba(255,255,255,.05);
        }

        .form-group{
            margin-bottom:28px;
        }

        label{
            display:block;
            margin-bottom:12px;
            color:#67e8f9;
            font-weight:bold;
            font-size:15px;
        }

        input,
        textarea{
            width:100%;
            border:none;
            outline:none;
            padding:18px 20px;
            border-radius:18px;
            background:#08111f;
            color:white;
            font-size:15px;
            border:1px solid rgba(255,255,255,.05);
            transition:.3s;
        }

        input:focus,
        textarea:focus{
            border-color:#67e8f9;
            box-shadow:0 0 20px rgba(103,232,249,.15);
        }

        textarea{
            resize:none;
            min-height:140px;
        }

        input[type="file"]{
            padding:14px;
            cursor:pointer;
        }

        .preview-box{
            width:100%;
            margin-top:20px;
            display:none;
        }

        .preview-box img{
            width:100%;
            max-height:320px;
            object-fit:cover;
            border-radius:20px;
            border:1px solid rgba(255,255,255,.08);
        }

        .save-btn{
            width:100%;
            padding:18px;
            border:none;
            border-radius:20px;
            background:#67e8f9;
            color:#08111f;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
        }

        .save-btn:hover{
            transform:translateY(-3px);
            box-shadow:0 0 30px rgba(103,232,249,.4);
        }

        .error-box{
            background:#ff4d6d;
            padding:20px;
            border-radius:20px;
            margin-bottom:25px;
        }

        .error-box ul{
            padding-left:20px;
        }

        @media(max-width:768px){

            body{
                padding:20px;
            }

            h1{
                font-size:32px;
            }

            .form-card{
                padding:24px;
                border-radius:24px;
            }

        }

    </style>

</head>

<body>

    <div class="container">

        <div class="topbar">

            <h1>ADD PRODUCT</h1>

            <a
                href="/admin/products"
                class="back-btn"
            >
                ← Back
            </a>

        </div>

        <?php if($errors->any()): ?>

        <div class="error-box">

            <ul>

                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <li><?php echo e($error); ?></li>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </ul>

        </div>

        <?php endif; ?>

        <div class="form-card">

            <form
                action="/admin/products"
                method="POST"
                enctype="multipart/form-data"
            >

                <?php echo csrf_field(); ?>

                <div class="form-group">

                    <label>PRODUCT NAME</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter product name"
                        value="<?php echo e(old('name')); ?>"
                    >

                </div>

                <div class="form-group">

                    <label>PRODUCT IMAGE</label>

                    <input
                        type="file"
                        name="image"
                        id="imageInput"
                    >

                    <div
                        class="preview-box"
                        id="previewBox"
                    >
                        <img
                            id="previewImage"
                            src=""
                        >
                    </div>

                </div>

                <div class="form-group">

                    <label>PRICE</label>

                    <input
                        type="number"
                        name="price"
                        placeholder="Enter product price"
                        value="<?php echo e(old('price')); ?>"
                    >

                </div>

                <div class="form-group">

                    <label>DESCRIPTION</label>

                    <textarea
                        name="description"
                        placeholder="Enter product description"
                    ><?php echo e(old('description')); ?></textarea>

                </div>

                <div class="form-group">

                    <label>CATEGORY</label>

                    <input
                        type="text"
                        name="category"
                        placeholder="Example: Blox Fruits"
                        value="<?php echo e(old('category')); ?>"
                    >

                </div>

                <button
                    type="submit"
                    class="save-btn"
                >
                    SAVE PRODUCT
                </button>

            </form>

        </div>

    </div>

    <script>

        const imageInput = document.getElementById('imageInput');

        const previewBox = document.getElementById('previewBox');

        const previewImage = document.getElementById('previewImage');

        imageInput.addEventListener('change', function(e){

            const file = e.target.files[0];

            if(file){

                previewImage.src = URL.createObjectURL(file);

                previewBox.style.display = 'block';

            }

        });

    </script>

</body>

</html><?php /**PATH C:\zee_store\resources\views/admin/products/create.blade.php ENDPATH**/ ?>