<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product</title>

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

        .container{
            max-width:700px;
            margin:auto;
            background:#101b2e;
            padding:40px;
            border-radius:24px;
        }

        h1{
            margin-bottom:30px;
            color:#67e8f9;
        }

        .form-group{
            margin-bottom:25px;
        }

        label{
            display:block;
            margin-bottom:10px;
            font-weight:bold;
        }

        input,
        textarea,
        select{
            width:100%;
            padding:14px;
            border:none;
            border-radius:14px;
            background:#1a2740;
            color:white;
            outline:none;
        }

        textarea{
            min-height:120px;
            resize:none;
        }

        img{
            width:180px;
            border-radius:18px;
            margin-bottom:20px;
            box-shadow:0 0 20px rgba(103,232,249,.4);
        }

        .btn{
            padding:14px 28px;
            border:none;
            border-radius:50px;
            background:#67e8f9;
            color:#08111f;
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
        }

        .btn:hover{
            transform:translateY(-3px);
            box-shadow:0 0 25px #67e8f9;
        }

        .back-btn{
            display:inline-block;
            margin-bottom:30px;
            color:#67e8f9;
            text-decoration:none;
        }

    </style>

</head>

<body>

    <div class="container">

        <a href="/admin/products" class="back-btn">
            ← Back To Products
        </a>

        <h1>EDIT PRODUCT</h1>

        <form
            action="/admin/products/{{ $product->id }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <!-- IMAGE -->

            <div class="form-group">

                <label>Current Image</label>

                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                >

            </div>

            <!-- NEW IMAGE -->

            <div class="form-group">

                <label>Change Image</label>

                <input
                    type="file"
                    name="image"
                >

            </div>

            <!-- NAME -->

            <div class="form-group">

                <label>Product Name</label>

                <input
                    type="text"
                    name="name"
                    value="{{ $product->name }}"
                >

            </div>

            <!-- PRICE -->

            <div class="form-group">

                <label>Price</label>

                <input
                    type="number"
                    name="price"
                    value="{{ $product->price }}"
                >

            </div>

            <!-- CATEGORY -->

            <div class="form-group">

                <label>Category</label>

                <input
                    type="text"
                    name="category"
                    value="{{ $product->category }}"
                >

            </div>

            <!-- DESCRIPTION -->

            <div class="form-group">

                <label>Description</label>

                <textarea name="description">{{ $product->description }}</textarea>

            </div>

            <!-- BUTTON -->

            <button class="btn">
                UPDATE PRODUCT
            </button>

        </form>

    </div>

</body>

</html>