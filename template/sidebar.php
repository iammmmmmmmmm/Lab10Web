
<?php
$user = Auth::user();
?>

<aside style="
    width: 220px;
    background-color: #e9eef5;
    padding: 20px;
    border-radius: 8px;
">

    <h3>Menu Navigasi</h3>

    <ul style="list-style: none; padding: 0;">

        <li style="margin-bottom: 15px;">
            <a href="/lab10_php_oop/index.php/artikel/index">
                Data Artikel
            </a>
        </li>

        <?php if (Auth::check()): ?>

            <li style="margin-bottom: 15px;">
                <a href="/lab10_php_oop/index.php/artikel/tambah">
                    Tambah Artikel
                </a>
            </li>

            <li style="margin-bottom: 15px;">
                <a href="/lab10_php_oop/index.php/dashboard/index">
                    Dashboard
                </a>
            </li>

            <?php if (($user['role'] ?? '') === 'admin'): ?>
                <li style="margin-bottom: 15px;">
                    <a href="/lab10_php_oop/index.php/admin/index">
                        Halaman Admin
                    </a>
                </li>
            <?php endif; ?>

            <li style="margin-bottom: 15px;">
                <a href="/lab10_php_oop/index.php/auth/logout">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li style="margin-bottom: 15px;">
                <a href="/lab10_php_oop/index.php/auth/login">
                    Login
                </a>
            </li>

            <li style="margin-bottom: 15px;">
                <a href="/lab10_php_oop/index.php/auth/register">
                    Registrasi
                </a>
            </li>

        <?php endif; ?>

    </ul>

</aside>
