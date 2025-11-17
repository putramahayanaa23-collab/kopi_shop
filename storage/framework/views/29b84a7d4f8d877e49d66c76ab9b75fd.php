<!DOCTYPE html>
<html>
<head>
    <title>Detail Coffee Shop</title>
    <style>
        body { 
            font-family: Arial; 
            padding: 20px; 
            max-width: 700px;
            margin: auto;
        }

        .container {
            text-align: center;
        }

        img {
            width: 100%;
            max-width: 400px;
            height: 260px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #333;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #555;
        }

        ul {
            text-align: left;
            display: inline-block;
        }
    </style>
</head>
<body>

    <div class="container">

        <h1><?php echo e($coffee['name']); ?></h1>

        <img src="<?php echo e($coffee['image']); ?>" alt="Coffee Image">

        <p><strong>Alamat:</strong> <?php echo e($coffee['address']); ?></p>

        <h3>Menu:</h3>
        <ul>
            <?php $__currentLoopData = $coffee['menu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($item); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <a class="back-btn" href="/">⬅ Kembali ke Daftar</a>

    </div>

</body>
</html>
<?php /**PATH C:\Users\lllll\Documents\xamp\htdocs\kopi_shop\resources\views/coffee/detail.blade.php ENDPATH**/ ?>