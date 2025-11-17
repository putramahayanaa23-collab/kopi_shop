<!DOCTYPE html>
<html>
<head>
    <title>Daftar Coffee Shop</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .card {
            width: 260px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            margin: 10px;
            display: inline-block;
            vertical-align: top;
            text-align: center;
        }
        img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 6px;
        }
        a { text-decoration: none; color: #333; font-weight: bold; }
    </style>
</head>
<body>

    <h1>Daftar Coffee Shop di Denpasar</h1>

    <?php $__currentLoopData = $coffees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coffee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card">
            <img src="<?php echo e($coffee['image']); ?>" alt="Gambar Coffee Shop">
            <h3><?php echo e($coffee['name']); ?></h3>
            <p><?php echo e($coffee['address']); ?></p>
            <a href="/coffee/<?php echo e($coffee['id']); ?>">Lihat Detail</a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</body>
</html>
<?php /**PATH C:\Users\lllll\Documents\xamp\htdocs\kopi_shop\resources\views/coffee/index.blade.php ENDPATH**/ ?>