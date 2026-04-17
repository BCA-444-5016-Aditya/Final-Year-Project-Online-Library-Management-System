<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$navItems = [
    [
        'label' => 'Dashboard',
        'icon'  => 'fa-home',
        'href'  => 'dashboard.php',
        'pages' => ['dashboard.php'],
    ],
    [
        'label'    => 'Categories',
        'icon'     => 'fa-tags',
        'dropdown' => [
            ['label' => 'Add Category',    'icon' => 'fa-plus-circle',  'href' => 'add-category.php'],
            ['label' => 'Manage Categories','icon' => 'fa-list',         'href' => 'manage-categories.php'],
        ],
        'pages' => ['add-category.php','manage-categories.php','edit-category.php'],
    ],
    [
        'label'    => 'Authors',
        'icon'     => 'fa-user',
        'dropdown' => [
            ['label' => 'Add Author',    'icon' => 'fa-plus-circle', 'href' => 'add-author.php'],
            ['label' => 'Manage Authors','icon' => 'fa-list',        'href' => 'manage-authors.php'],
        ],
        'pages' => ['add-author.php','manage-authors.php','edit-author.php'],
    ],
    [
        'label'    => 'Books',
        'icon'     => 'fa-book',
        'dropdown' => [
            ['label' => 'Add Book',    'icon' => 'fa-plus-circle', 'href' => 'add-book.php'],
            ['label' => 'Manage Books','icon' => 'fa-list',        'href' => 'manage-books.php'],
        ],
        'pages' => ['add-book.php','manage-books.php','edit-book.php','change-bookimg.php'],
    ],
    [
        'label'    => 'Issue Books',
        'icon'     => 'fa-exchange',
        'dropdown' => [
            ['label' => 'Issue New Book',      'icon' => 'fa-plus-circle', 'href' => 'issue-book.php'],
            ['label' => 'Manage Issued Books', 'icon' => 'fa-list',        'href' => 'manage-issued-books.php'],
        ],
        'pages' => ['issue-book.php','manage-issued-books.php','update-issue-bookdeails.php'],
    ],
    [
        'label' => 'Students',
        'icon'  => 'fa-users',
        'href'  => 'reg-students.php',
        'pages' => ['reg-students.php','student-history.php'],
    ],
    [
        'label' => 'Password',
        'icon'  => 'fa-key',
        'href'  => 'change-password.php',
        'pages' => ['change-password.php'],
    ],
];
?>
<!-------ADMIN HEADER START------->
<header class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-50 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="dashboard.php" style="text-decoration:none;"
               class="flex items-center gap-3 shrink-0">
                <div class="h-9 w-9 rounded-xl bg-slate-800 flex items-center justify-center">
                    <i class="fa fa-book" style="color:white; font-size:1rem;"></i>
                </div>
                <div class="hidden sm:block">
                    <p class="font-serif font-bold text-slate-900 text-lg leading-none">LibraryHub</p>
                    <p class="text-xs text-slate-400 leading-none mt-0.5">Admin Panel</p>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-1">
                <?php foreach($navItems as $item):
                    $isActive = in_array($currentPage, $item['pages']);
                ?>
                <?php if(isset($item['dropdown'])): ?>
                <!-- Dropdown Item -->
                <div class="relative group">
                    <button
                        class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-medium transition
                               <?php echo $isActive
                                   ? 'bg-slate-800 text-white'
                                   : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'; ?>">
                        <i class="fa <?php echo $item['icon']; ?>"
                           style="font-size:0.8rem;"></i>
                        <?php echo $item['label']; ?>
                        <i class="fa fa-angle-down text-xs transition-transform duration-200 group-hover:rotate-180"
                           style="font-size:0.7rem;"></i>
                    </button>

                    <!-- Dropdown Panel -->
                    <div class="absolute top-full left-0 mt-2 w-52 rounded-2xl bg-white border border-slate-200
                                shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible
                                translate-y-1 group-hover:translate-y-0 transition-all duration-200 z-50 overflow-hidden">
                        <div class="p-2">
                            <?php foreach($item['dropdown'] as $drop): ?>
                            <a href="<?php echo $drop['href']; ?>" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-slate-50 transition group/item
                                      <?php echo $currentPage === $drop['href'] ? 'bg-slate-50' : ''; ?>">
                                <div class="h-7 w-7 rounded-lg bg-slate-100 group-hover/item:bg-slate-200 transition
                                            flex items-center justify-center shrink-0">
                                    <i class="fa <?php echo $drop['icon']; ?>"
                                       style="color:#475569; font-size:0.7rem;"></i>
                                </div>
                                <span class="text-sm font-medium text-slate-700 group-hover/item:text-slate-900">
                                    <?php echo $drop['label']; ?>
                                </span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php else: ?>
                <!-- Direct Link -->
                <a href="<?php echo $item['href']; ?>" style="text-decoration:none;"
                   class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-medium transition
                          <?php echo $isActive
                              ? 'bg-slate-800 text-white'
                              : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'; ?>">
                    <i class="fa <?php echo $item['icon']; ?>"
                       style="font-size:0.8rem;"></i>
                    <?php echo $item['label']; ?>
                </a>
                <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <!-- Right: Admin Info + Logout -->
            <div class="hidden lg:flex items-center gap-3">
                <!-- Admin Badge -->
                <div class="flex items-center gap-2 rounded-xl bg-slate-100 px-3 py-2">
                    <div class="h-6 w-6 rounded-lg bg-slate-700 flex items-center justify-center">
                        <i class="fa fa-user" style="color:white; font-size:0.65rem;"></i>
                    </div>
                    <span class="text-xs font-semibold text-slate-700">
                        <?php echo isset($_SESSION['alogin']) ? htmlentities($_SESSION['alogin']) : 'Admin'; ?>
                    </span>
                </div>
                <!-- Logout -->
                <a href="logout.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-xl bg-red-600 text-white px-4 py-2 text-sm font-semibold hover:bg-red-700 transition shadow-sm shadow-red-600/20">
                    <i class="fa fa-sign-out" style="font-size:0.85rem;"></i>
                    Log Out
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button id="mobileMenuBtn" onclick="toggleMobileMenu()"
                class="lg:hidden flex items-center justify-center h-10 w-10 rounded-xl bg-slate-100 hover:bg-slate-200 transition">
                <i class="fa fa-bars" id="menuIcon" style="color:#475569;"></i>
            </button>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">

            <?php foreach($navItems as $item):
                $isActive = in_array($currentPage, $item['pages']);
            ?>
            <?php if(isset($item['dropdown'])): ?>

            <!-- Mobile Dropdown -->
            <div>
                <button onclick="toggleMobileDropdown(this)"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                           <?php echo $isActive ? 'bg-slate-800 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                    <i class="fa <?php echo $item['icon']; ?>"
                       style="font-size:0.85rem; <?php echo $isActive ? 'color:white' : 'color:#475569'; ?>"></i>
                    <span class="flex-1 text-left"><?php echo $item['label']; ?></span>
                    <i class="fa fa-angle-down text-xs transition-transform duration-200" style="font-size:0.75rem;"></i>
                </button>
                <div class="mobile-dropdown hidden pl-4 mt-1 space-y-1">
                    <?php foreach($item['dropdown'] as $drop): ?>
                    <a href="<?php echo $drop['href']; ?>" style="text-decoration:none;"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                        <i class="fa <?php echo $drop['icon']; ?>" style="color:#94a3b8; font-size:0.8rem;"></i>
                        <?php echo $drop['label']; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php else: ?>
            <a href="<?php echo $item['href']; ?>" style="text-decoration:none;"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                      <?php echo $isActive ? 'bg-slate-800 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                <i class="fa <?php echo $item['icon']; ?>"
                   style="font-size:0.85rem; <?php echo $isActive ? 'color:white' : 'color:#475569'; ?>"></i>
                <?php echo $item['label']; ?>
            </a>
            <?php endif; ?>
            <?php endforeach; ?>

            <!-- Mobile Admin Info + Logout -->
            <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2 rounded-xl bg-slate-100 px-3 py-2">
                    <div class="h-6 w-6 rounded-lg bg-slate-700 flex items-center justify-center">
                        <i class="fa fa-user-secret" style="color:white; font-size:0.65rem;"></i>
                    </div>
                    <span class="text-xs font-semibold text-slate-700">
                        <?php echo isset($_SESSION['alogin']) ? htmlentities($_SESSION['alogin']) : 'Admin'; ?>
                    </span>
                </div>
                <a href="logout.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-xl bg-red-600 text-white px-4 py-2 text-sm font-semibold hover:bg-red-700 transition">
                    <i class="fa fa-sign-out" style="font-size:0.85rem;"></i>
                    Log Out
                </a>
            </div>

        </div>
    </div>
</header>
<!-------ADMIN HEADER END------->

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const icon = document.getElementById('menuIcon');
        const isHidden = menu.classList.contains('hidden');
        menu.classList.toggle('hidden', !isHidden);
        icon.className = isHidden ? 'fa fa-times' : 'fa fa-bars';
    }

    function toggleMobileDropdown(btn) {
        const dropdown = btn.nextElementSibling;
        const icon = btn.querySelector('.fa-angle-down');
        const isHidden = dropdown.classList.contains('hidden');
        dropdown.classList.toggle('hidden', !isHidden);
        icon.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
    }
</script>