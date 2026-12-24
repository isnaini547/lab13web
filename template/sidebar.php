<nav>
    <?php if (isset($_SESSION['user'])): ?>
        <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
        <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
        <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
        <a href="/lab10_php_oop/auth/logout">Logout</a>
    <?php else: ?>
        <a href="/lab10_php_oop/auth/login">Login</a>
        <a href="/lab10_php_oop/auth/register">Register</a>
    <?php endif; ?>
</nav>


