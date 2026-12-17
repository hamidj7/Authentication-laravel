<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>authentication</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bolder" href="#">Auth App</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="<?php echo e(route('home')); ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a>
        </li> 
        <li class="nav-item">
          <a class="nav-link" href="<?php echo e(route('register')); ?>">Register</a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(route('post.index')); ?>" class="nav-link">Post</a>
        </li>
      </ul>
      <div class="d-flex">
      <?php if(auth()->check()): ?>
          <h5 class="me-1"> <?php echo e(auth()->user()->name); ?> </h5>
          <a href="<?php echo e(route('logout')); ?>" class="btn btn-sm btn-danger">Logout</a>
      <?php else: ?>
          <a href="<?php echo e(route('login')); ?>" class="btn btn-sm btn-outline-dark me-1">Login</a>
          <a href="<?php echo e(route('register')); ?>" class="btn btn-sm btn-secondary">Register</a>
      <?php endif; ?>

      </div>
  
    </div>
  </div>
</nav><?php /**PATH C:\xampp\htdocs\all of projects\php\LARAVEL\Authentication\resources\views/layout/header.blade.php ENDPATH**/ ?>