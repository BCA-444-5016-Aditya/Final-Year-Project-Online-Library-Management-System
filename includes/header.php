<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Brand -->
            <a href="index.php" class="flex items-center gap-3">
                <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center shadow-lg">
                    <i class="fa fa-book text-lg"></i>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-serif leading-none">
                        LibraryHub
                    </h1>
                    <p class="text-xs text-slate-500 mt-1 hidden sm:block">
                        Modern Library Management System
                    </p>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-3">
                <?php if (!empty($_SESSION['login'])) { ?>
                    <a href="dashboard.php" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        <i class="fa fa-dashboard mr-2 text-blue-600"></i>Dashboard
                    </a>

                    <a href="issued-books.php" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        <i class="fa fa-book mr-2 text-blue-600"></i>Issued Books
                    </a>

                    <!-- Account Dropdown -->
                    <div class="relative group">
                        <button class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition inline-flex items-center">
                            <i class="fa fa-user mr-2 text-blue-600"></i>Account
                            <i class="fa fa-angle-down ml-2"></i>
                        </button>

                        <div class="absolute right-0 mt-1 w-52 rounded-2xl bg-white border border-slate-200 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200">
                            <a href="my-profile.php" class="flex items-center px-4 py-3 text-sm text-slate-700 hover:bg-slate-50 rounded-t-2xl">
                                <i class="fa fa-user-circle mr-3 text-blue-600"></i>My Profile
                            </a>
                            <a href="change-password.php" class="flex items-center px-4 py-3 text-sm text-slate-700 hover:bg-slate-50 rounded-b-2xl">
                                <i class="fa fa-lock mr-3 text-blue-600"></i>Change Password
                            </a>
                        </div>
                    </div>

                    <a href="logout.php" class="ml-2 inline-flex items-center rounded-xl bg-red-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-600 transition shadow-lg shadow-red-500/20">
                        <i class="fa fa-sign-out mr-2"></i>Log Out
                    </a>
                <?php } else { ?>
                    <a href="index.php" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        <i class="fa fa-home mr-2 text-blue-600"></i>Home
                    </a>

                    <a href="index.php#ulogin" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        <i class="fa fa-sign-in mr-2 text-blue-600"></i>User Login
                    </a>

                    <a href="signup.php" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        <i class="fa fa-user-plus mr-2 text-blue-600"></i>User Signup
                    </a>

                    <a href="adminlogin.php" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        <i class="fa fa-lock mr-2 text-blue-600"></i>Admin Login
                    </a>
                <?php } ?>
            </div>

            <!-- Mobile Toggle -->
            <button id="mobileMenuButton" class="md:hidden inline-flex items-center justify-center h-11 w-11 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                <i class="fa fa-bars text-lg"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white">
        <div class="px-4 py-4 space-y-2">
            <?php if (!empty($_SESSION['login'])) { ?>
                <a href="dashboard.php" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-dashboard mr-3 text-blue-600"></i>Dashboard
                </a>

                <a href="issued-books.php" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-book mr-3 text-blue-600"></i>Issued Books
                </a>

                <a href="my-profile.php" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-user-circle mr-3 text-blue-600"></i>My Profile
                </a>

                <a href="change-password.php" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-lock mr-3 text-blue-600"></i>Change Password
                </a>

                <a href="logout.php" class="flex items-center justify-center rounded-xl bg-red-500 px-4 py-3 text-sm font-semibold text-white hover:bg-red-600 transition">
                    <i class="fa fa-sign-out mr-2"></i>Log Out
                </a>
            <?php } else { ?>
                <a href="index.php" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-home mr-3 text-blue-600"></i>Home
                </a>

                <a href="index.php#ulogin" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-sign-in mr-3 text-blue-600"></i>User Login
                </a>

                <a href="signup.php" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-user-plus mr-3 text-blue-600"></i>User Signup
                </a>

                <a href="adminlogin.php" class="flex items-center rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa fa-lock mr-3 text-blue-600"></i>Admin Login
                </a>
            <?php } ?>
        </div>
    </div>
</header>

<script>
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileMenuButton.addEventListener('click', function () {
        mobileMenu.classList.toggle('hidden');
    });
</script>