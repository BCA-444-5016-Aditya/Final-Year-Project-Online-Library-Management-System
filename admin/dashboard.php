<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
  { 
header('location:index.php');
}
else{

// --- All Data Queries ---

// Total books
$sql = "SELECT id FROM tblbooks";
$query = $dbh->prepare($sql);
$query->execute();
$listdbooks = $query->rowCount();

// Books not returned
$sql2 = "SELECT id FROM tblissuedbookdetails WHERE (RetrunStatus='' OR RetrunStatus IS NULL)";
$query2 = $dbh->prepare($sql2);
$query2->execute();
$returnedbooks = $query2->rowCount();

// Registered students
$sql3 = "SELECT id FROM tblstudents";
$query3 = $dbh->prepare($sql3);
$query3->execute();
$regstds = $query3->rowCount();

// Authors
$sql4 = "SELECT id FROM tblauthors";
$query4 = $dbh->prepare($sql4);
$query4->execute();
$listdathrs = $query4->rowCount();

// Categories
$sql5 = "SELECT id FROM tblcategory";
$query5 = $dbh->prepare($sql5);
$query5->execute();
$listdcats = $query5->rowCount();

// Total issued books (all time)
$sql6 = "SELECT id FROM tblissuedbookdetails";
$query6 = $dbh->prepare($sql6);
$query6->execute();
$totalissuedbooks = $query6->rowCount();

// Admin username
$adminName = htmlentities($_SESSION['alogin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub Admin Dashboard" />
    <title>LibraryHub | Admin Dashboard</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans:  ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <?php include('includes/header.php'); ?>

    <main class="relative min-h-screen py-12">

        <!-- Background Decorations -->
        <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute top-0 left-0 h-72 w-72 rounded-full bg-slate-300/20 blur-3xl"></div>
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-slate-400/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-slate-200/30 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Banner -->
            <div class="rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 text-white px-8 py-10 shadow-2xl mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div>
                    <p class="text-slate-400 text-sm font-medium mb-1">
                        <i class="fa fa-shield mr-1"></i> Admin Panel
                    </p>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold">
                        Welcome, <?php echo $adminName; ?>
                    </h1>
                    <p class="mt-2 text-slate-400 text-sm">
                        Here's a complete overview of your library system.
                    </p>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs text-slate-400">Logged in as</p>
                        <p class="text-sm font-semibold text-white"><?php echo $adminName; ?></p>
                        <p class="text-xs text-slate-500 mt-0.5">Administrator</p>
                    </div>
                    <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-white/10">
                        <i class="fa fa-user" style="font-size:2rem; color:rgba(255,255,255,0.8);"></i>
                    </div>
                </div>
            </div>

            <!-- Primary Stat Cards -->
            <h2 class="font-serif text-xl font-bold text-slate-800 mb-4">Library Overview</h2>
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-5 mb-5">

                <!-- Books Listed -->
                <a href="manage-books.php"
                   class="group rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-6 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-14 w-14 rounded-2xl bg-blue-50 group-hover:bg-blue-100 transition flex items-center justify-center">
                        <i class="fa fa-book" style="font-size:1.5rem; color:#2563eb;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($listdbooks); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Books Listed</p>
                        <p class="text-xs text-blue-500 font-medium mt-1 group-hover:underline">
                            Manage <i class="fa fa-arrow-right ml-1"></i>
                        </p>
                    </div>
                </a>

                <!-- Books Not Returned -->
                <a href="manage-issued-books.php"
                   class="group rounded-3xl bg-white border border-amber-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-6 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-14 w-14 rounded-2xl bg-amber-50 group-hover:bg-amber-100 transition flex items-center justify-center">
                        <i class="fa fa-clock-o" style="font-size:1.5rem; color:#f59e0b;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($returnedbooks); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Pending Returns</p>
                        <?php if($returnedbooks > 0): ?>
                        <p class="text-xs text-amber-500 font-medium mt-1">
                            <i class="fa fa-exclamation-circle mr-1"></i> Needs attention
                        </p>
                        <?php else: ?>
                        <p class="text-xs text-green-500 font-medium mt-1">
                            <i class="fa fa-check-circle mr-1"></i> All returned
                        </p>
                        <?php endif; ?>
                    </div>
                </a>

                <!-- Registered Students -->
                <a href="reg-students.php"
                   class="group rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-6 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-14 w-14 rounded-2xl bg-indigo-50 group-hover:bg-indigo-100 transition flex items-center justify-center">
                        <i class="fa fa-users" style="font-size:1.5rem; color:#4f46e5;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($regstds); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Registered Students</p>
                        <p class="text-xs text-indigo-500 font-medium mt-1 group-hover:underline">
                            View all <i class="fa fa-arrow-right ml-1"></i>
                        </p>
                    </div>
                </a>

                <!-- Authors -->
                <a href="manage-authors.php"
                   class="group rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-6 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-14 w-14 rounded-2xl bg-green-50 group-hover:bg-green-100 transition flex items-center justify-center">
                        <i class="fa fa-user" style="font-size:1.5rem; color:#16a34a;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($listdathrs); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Authors Listed</p>
                        <p class="text-xs text-green-500 font-medium mt-1 group-hover:underline">
                            Manage <i class="fa fa-arrow-right ml-1"></i>
                        </p>
                    </div>
                </a>

                <!-- Categories -->
                <a href="manage-categories.php"
                   class="group rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-6 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-14 w-14 rounded-2xl bg-cyan-50 group-hover:bg-cyan-100 transition flex items-center justify-center">
                        <i class="fa fa-tags" style="font-size:1.5rem; color:#0891b2;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($listdcats); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Categories</p>
                        <p class="text-xs text-cyan-500 font-medium mt-1 group-hover:underline">
                            Manage <i class="fa fa-arrow-right ml-1"></i>
                        </p>
                    </div>
                </a>

                <!-- Total Issued (all time) -->
                <a href="manage-issued-books.php"
                   class="group rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-6 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-14 w-14 rounded-2xl bg-rose-50 group-hover:bg-rose-100 transition flex items-center justify-center">
                        <i class="fa fa-exchange" style="font-size:1.5rem; color:#e11d48;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($totalissuedbooks); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Total Issued (All Time)</p>
                        <p class="text-xs text-rose-500 font-medium mt-1 group-hover:underline">
                            View records <i class="fa fa-arrow-right ml-1"></i>
                        </p>
                    </div>
                </a>

            </div>

            <!-- Quick Actions -->
            <h2 class="font-serif text-xl font-bold text-slate-800 mb-4 mt-10">Quick Actions</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-10">

                <a href="manage-books.php"
                   class="group flex flex-col items-center gap-3 rounded-2xl bg-white border border-slate-200 px-4 py-5 shadow-sm hover:shadow-md hover:border-blue-300 transition text-center no-underline">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 group-hover:bg-blue-100 transition flex items-center justify-center">
                        <i class="fa fa-book" style="color:#2563eb;"></i>
                    </div>
                    <p class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Manage Books</p>
                </a>

                <a href="manage-issued-books.php"
                   class="group flex flex-col items-center gap-3 rounded-2xl bg-white border border-slate-200 px-4 py-5 shadow-sm hover:shadow-md hover:border-amber-300 transition text-center no-underline">
                    <div class="h-12 w-12 rounded-xl bg-amber-50 group-hover:bg-amber-100 transition flex items-center justify-center">
                        <i class="fa fa-exchange" style="color:#f59e0b;"></i>
                    </div>
                    <p class="text-xs font-semibold text-slate-700 group-hover:text-amber-600">Issued Books</p>
                </a>

                <a href="reg-students.php"
                   class="group flex flex-col items-center gap-3 rounded-2xl bg-white border border-slate-200 px-4 py-5 shadow-sm hover:shadow-md hover:border-indigo-300 transition text-center no-underline">
                    <div class="h-12 w-12 rounded-xl bg-indigo-50 group-hover:bg-indigo-100 transition flex items-center justify-center">
                        <i class="fa fa-users" style="color:#4f46e5;"></i>
                    </div>
                    <p class="text-xs font-semibold text-slate-700 group-hover:text-indigo-600">Students</p>
                </a>

                <a href="manage-authors.php"
                   class="group flex flex-col items-center gap-3 rounded-2xl bg-white border border-slate-200 px-4 py-5 shadow-sm hover:shadow-md hover:border-green-300 transition text-center no-underline">
                    <div class="h-12 w-12 rounded-xl bg-green-50 group-hover:bg-green-100 transition flex items-center justify-center">
                        <i class="fa fa-user" style="color:#16a34a;"></i>
                    </div>
                    <p class="text-xs font-semibold text-slate-700 group-hover:text-green-600">Authors</p>
                </a>

                <a href="manage-categories.php"
                   class="group flex flex-col items-center gap-3 rounded-2xl bg-white border border-slate-200 px-4 py-5 shadow-sm hover:shadow-md hover:border-cyan-300 transition text-center no-underline">
                    <div class="h-12 w-12 rounded-xl bg-cyan-50 group-hover:bg-cyan-100 transition flex items-center justify-center">
                        <i class="fa fa-tags" style="color:#0891b2;"></i>
                    </div>
                    <p class="text-xs font-semibold text-slate-700 group-hover:text-cyan-600">Categories</p>
                </a>

                <!-- <a href="dashboard.php"
                   class="group flex flex-col items-center gap-3 rounded-2xl bg-white border border-slate-200 px-4 py-5 shadow-sm hover:shadow-md hover:border-slate-400 transition text-center no-underline">
                    <div class="h-12 w-12 rounded-xl bg-slate-100 group-hover:bg-slate-200 transition flex items-center justify-center">
                        <i class="fa fa-cog" style="color:#475569;"></i>
                    </div>
                    <p class="text-xs font-semibold text-slate-700 group-hover:text-slate-900">Settings</p>
                </a> -->

            </div>

            <!-- System Summary Strip -->
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm px-6 py-5 flex flex-wrap gap-6 items-center justify-between">
                <p class="text-sm font-semibold text-slate-600 flex items-center gap-2">
                    <i class="fa fa-info-circle" style="color:#2563eb;"></i>
                    System Summary
                </p>
                <div class="flex flex-wrap gap-6">
                    <div class="text-center">
                        <p class="text-xl font-bold text-slate-900"><?php echo $listdbooks; ?></p>
                        <p class="text-xs text-slate-400">Books</p>
                    </div>
                    <div class="w-px bg-slate-200 self-stretch hidden sm:block"></div>
                    <div class="text-center">
                        <p class="text-xl font-bold text-slate-900"><?php echo $regstds; ?></p>
                        <p class="text-xs text-slate-400">Students</p>
                    </div>
                    <div class="w-px bg-slate-200 self-stretch hidden sm:block"></div>
                    <div class="text-center">
                        <p class="text-xl font-bold text-slate-900"><?php echo $listdathrs; ?></p>
                        <p class="text-xs text-slate-400">Authors</p>
                    </div>
                    <div class="w-px bg-slate-200 self-stretch hidden sm:block"></div>
                    <div class="text-center">
                        <p class="text-xl font-bold text-slate-900"><?php echo $listdcats; ?></p>
                        <p class="text-xs text-slate-400">Categories</p>
                    </div>
                    <div class="w-px bg-slate-200 self-stretch hidden sm:block"></div>
                    <div class="text-center">
                        <p class="text-xl font-bold <?php echo $returnedbooks > 0 ? 'text-amber-500' : 'text-green-600'; ?>">
                            <?php echo $returnedbooks; ?>
                        </p>
                        <p class="text-xs text-slate-400">Pending</p>
                    </div>
                    <div class="w-px bg-slate-200 self-stretch hidden sm:block"></div>
                    <div class="text-center">
                        <p class="text-xl font-bold text-slate-900"><?php echo $totalissuedbooks; ?></p>
                        <p class="text-xs text-slate-400">Total Issued</p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>
</body>
</html>
<?php } ?>