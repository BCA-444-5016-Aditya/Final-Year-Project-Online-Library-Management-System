<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

if(isset($_POST['create']))
{
$category = $_POST['category'];
$status   = $_POST['status'];
$sql      = "INSERT INTO tblcategory(CategoryName,Status) VALUES(:category,:status)";
$query    = $dbh->prepare($sql);
$query->bindParam(':category', $category, PDO::PARAM_STR);
$query->bindParam(':status',   $status,   PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId) {
    $_SESSION['msg'] = "Category \"" . htmlspecialchars($category) . "\" added successfully.";
    header('location:manage-categories.php');
} else {
    $_SESSION['error'] = "Something went wrong. Please try again.";
    header('location:manage-categories.php');
}
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Add Category" />
    <title>LibraryHub | Add Category</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="../assets/css/font-awesome.css" rel="stylesheet" />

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
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-cyan-200/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-slate-200/30 blur-3xl"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-cyan-100 text-cyan-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-plus-circle mr-2"></i> Category Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Add New Category</h1>
                    <p class="mt-1 text-slate-500 text-sm">Create a new book category to organize the library catalog.</p>
                </div>
                <a href="manage-categories.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Categories
                </a>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left: Info Panel -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Icon Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-cyan-600 to-cyan-800 text-white p-7 shadow-xl text-center">
                        <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-white/20 mb-4 mx-auto">
                            <i class="fa fa-tags" style="font-size:1.8rem;"></i>
                        </div>
                        <h3 class="font-serif text-lg font-bold">New Category</h3>
                        <p class="text-cyan-200 text-sm mt-2 leading-relaxed">
                            Categories help organize your library and make books easier to find.
                        </p>
                    </div>

                    <!-- Tips Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            Tips
                        </h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#0891b2;"></i>
                                Use clear, descriptive names
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#0891b2;"></i>
                                Set inactive to hide from students
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#0891b2;"></i>
                                Active categories appear in book forms
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#0891b2;"></i>
                                You can edit or delete categories later
                            </li>
                        </ul>

                        <!-- Quick Links -->
                        <div class="mt-5 pt-5 border-t border-slate-100 space-y-2">
                            <a href="manage-categories.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-cyan-50 transition group">
                                <i class="fa fa-list" style="color:#0891b2; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-cyan-700">
                                    All Categories
                                </span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                            <a href="add-book.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-blue-50 transition group">
                                <i class="fa fa-book" style="color:#2563eb; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-blue-700">
                                    Add a Book
                                </span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                            <a href="dashboard.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-slate-50 transition group">
                                <i class="fa fa-home" style="color:#64748b; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">
                                    Dashboard
                                </span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right: Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-tag" style="color:#0891b2;"></i>
                                Category Details
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Fill in the details below to create a new category.
                            </p>
                        </div>

                        <form role="form" method="post" class="space-y-6">

                            <!-- Category Name -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-tag mr-2" style="color:#0891b2;"></i>
                                    Category Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-cyan-100 focus:border-cyan-500 transition"
                                    type="text"
                                    name="category"
                                    placeholder="e.g. Science Fiction, History, Programming..."
                                    autocomplete="off"
                                    required
                                />
                                <p class="text-xs text-slate-400 mt-1.5">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    This name will appear in book forms and the student catalog.
                                </p>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">
                                    <i class="fa fa-toggle-on mr-2" style="color:#0891b2;"></i>
                                    Category Status <span class="text-red-500">*</span>
                                </label>

                                <div class="grid sm:grid-cols-2 gap-3">

                                    <!-- Active Option -->
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="status" value="1"
                                               checked class="peer sr-only" />
                                        <div class="rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 flex items-center gap-3
                                                    peer-checked:border-green-500 peer-checked:bg-green-50 transition">
                                            <div class="h-10 w-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0
                                                        peer-checked:border-green-300">
                                                <i class="fa fa-check-circle"
                                                   style="color:#16a34a; font-size:1.1rem;"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-800 text-sm">Active</p>
                                                <p class="text-xs text-slate-400 mt-0.5">Visible in book forms</p>
                                            </div>
                                            <!-- Checkmark -->
                                            <div class="ml-auto hidden peer-checked:block">
                                                <span class="inline-flex items-center gap-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                                    Selected
                                                </span>
                                            </div>
                                        </div>
                                    </label>

                                    <!-- Inactive Option -->
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="status" value="0"
                                               class="peer sr-only" />
                                        <div class="rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 flex items-center gap-3
                                                    peer-checked:border-slate-400 peer-checked:bg-slate-100 transition">
                                            <div class="h-10 w-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0">
                                                <i class="fa fa-ban"
                                                   style="color:#94a3b8; font-size:1.1rem;"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-800 text-sm">Inactive</p>
                                                <p class="text-xs text-slate-400 mt-0.5">Hidden from book forms</p>
                                            </div>
                                            <div class="ml-auto hidden peer-checked:block">
                                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-200 text-slate-600 text-xs font-semibold px-2.5 py-1">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Selected
                                                </span>
                                            </div>
                                        </div>
                                    </label>

                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="border-t border-slate-100 pt-5 flex flex-col sm:flex-row gap-3">
                                <button
                                    type="submit"
                                    name="create"
                                    class="flex-1 rounded-xl bg-cyan-600 text-white py-3 font-semibold text-sm shadow-lg shadow-cyan-600/20 hover:bg-cyan-700 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-plus-circle"></i> Create Category
                                </button>
                                <a href="manage-categories.php" style="text-decoration:none;"
                                   class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition flex items-center justify-center gap-2">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <?php include('includes/footer.php'); ?>

</body>
</html>
<?php } ?>