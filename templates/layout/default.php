<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        Queue manager:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;700&display=swap" rel="stylesheet">

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <?= $this->Html->css(['cake']) // Kept 'cake.css', removed others to prevent conflicts ?>

    <style>
        /* 2. Remove the conflicting .container style from here */
        .top-nav {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: 0.5rem 4rem;
            max-width: 100%;
        }
        .top-nav-title a {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            text-decoration: none;
        }
        main {
            padding-top: 20px;
        }
    </style>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
   <nav class="top-nav">
    <div class="top-nav-title">
        <a href="<?= $this->Url->build('/queues') ?>"><span>הזמנות תורים</span></a>
    </div>

    <?php if ($this->Identity->isLoggedIn()): ?>
        <?= $this->Html->link(
            'התנתק',
            ['controller' => 'Users', 'action' => 'logout'],
            ['class' => 'btn btn-secondary']
        ) ?>
    <?php endif; ?>
</nav>
    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>