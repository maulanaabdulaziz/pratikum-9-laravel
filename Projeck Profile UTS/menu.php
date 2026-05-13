<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand">My Personal</a>

<ul class="navbar-nav ms-auto">
    <li class="nav-item"><a href="?page=home" class="nav-link">Home</a></li>
    <li class="nav-item"><a href="?page=about" class="nav-link">About</a></li>
    <li class="nav-item"><a href="?page=contact" class="nav-link">Contact</a></li>
    <li class="nav-item"><a href="?page=studies" class="nav-link">My Studies</a></li>

<?php if(isset($_SESSION['user'])) { ?>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            <?=$_SESSION['user']?>
        </a>
        <ul class="dropdown-menu">
            <li><a href="logout.php" class="dropdown-item">Logout</a></li>
        </ul>
    </li>
<?php } else { ?>
    <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
<?php } ?>

</ul>
</div>
</nav>