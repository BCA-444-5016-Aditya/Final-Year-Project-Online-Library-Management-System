<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

if(isset($_POST['update']))
{
$category = $_POST['category'];
$status   = $_POST['status'];
$catid    = intval($_GET['catid']);
$sql      = "UPDATE tblcategory SET CategoryName=:category, Status=:status WHERE id=:catid";
$query    = $dbh->prepare($sql);
$query->bindParam(':category', $category, PDO::PARAM_STR);
$query->bindParam(':status',   $status,   PDO::PARAM_STR);
$query->bindParam(':catid',    $catid,    PDO::PARAM_STR);
$query->execute();
$_SESSION['updatemsg'] = "Category updated successfully.";
header('location:manage-categories.php');
exit();
}

// Fetch category
$catid = intval($_GET['catid']);
$sql   = "SELECT * FROM tblcategory WHERE id=:catid";
$query = $dbh->prepare($sql);
$query->bindParam(':catid', $catid, PDO::PARAM_STR);
$query->execute();
$cat = $query->fetch(PDO::FETCH_OBJ);

if(!$cat) {
    header('location:manage-categories.php');
    exit();
}
$isActive = $cat->Status == 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Edit Category" />
    <title>LibraryHub | Edit Category</title>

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
                    <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-edit mr-2"></i> Category Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Edit Category</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Updating details for
                        <span class="font-semibold text-slate-700">"<?php echo htmlentities($cat->CategoryName); ?>"</span>
                    </p>
                </div>
                <a href="manage-categories.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Categories
                </a>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left: Info Panel -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Current Category Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-cyan-600 to-cyan-800 text-white p-7 shadow-xl text-center">
                        <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-white/20 mb-4 mx-auto">
                            <i class="fa fa-tag" style="font-size:1.8rem;"></i>
                        </div>
                        <h3 class="font-serif text-lg font-bold">
                            <?php echo htmlentities($cat->CategoryName); ?>
                        </h3>
                        <p class="text-cyan-200 text-xs mt-1 font-mono">Category ID #<?php echo htmlentities($cat->id); ?></p>
                        <div class="mt-4">
                            <?php if($isActive): ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-green-400/20 text-green-200 text-xs font-semibold px-4 py-1.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-green-400 animate-pulse"></span>
                                    Currently Active
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 text-white/60 text-xs font-semibold px-4 py-1.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-white/40"></span>
                                    Currently Inactive
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Meta Details Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6 space-y-4">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide">
                            Category Details
                        </h4>

                        <!-- ID -->
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">
                                <i class="fa fa-hashtag" style="color:#64748b; font-size:0.8rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Category ID</p>
                                <p class="text-sm font-semibold text-slate-800 font-mono">
                                    #<?php echo htmlentities($cat->id); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Created -->
                        <?php if(!empty($cat->CreationDate)): ?>
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-cyan-50 flex items-center justify-center shrink-0">
                                <i class="fa fa-calendar" style="color:#0891b2; font-size:0.8rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Created On</p>
                                <p class="text-sm font-semibold text-slate-800">
                                    <?php echo htmlentities($cat->CreationDate); ?>
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Last Updated -->
                        <?php if(!empty($cat->UpdationDate)): ?>
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                                <i class="fa fa-refresh" style="color:#f59e0b; font-size:0.8rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Last Updated</p>
                                <p class="text-sm font-semibold text-slate-800">
                                    <?php echo htmlentities($cat->UpdationDate); ?>
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Quick Links -->
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <a href="manage-categories.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-cyan-50 transition group">
                                <i class="fa fa-list" style="color:#0891b2; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-cyan-700">All Categories</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                            <a href="add-category.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-cyan-50 transition group">
                                <i class="fa fa-plus-circle" style="color:#0891b2; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-cyan-700">Add Category</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                            <a href="dashboard.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-slate-50 transition group">
                                <i class="fa fa-home" style="color:#64748b; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Dashboard</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right: Edit Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-edit" style="color:#f59e0b;"></i>
                                Update Category Details
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Edit the name or status, then save your changes.
                            </p>
                        </div>

                        <form role="form" method="post" class="space-y-6">

                            <!-- Category ID (read-only) -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-hashtag mr-2" style="color:#94a3b8;"></i>
                                    Category ID
                                    <span class="ml-2 text-xs font-normal text-slate-400 bg-slate-100 rounded-full px-2 py-0.5">
                                        <i class="fa fa-lock mr-1"></i>Read only
                                    </span>
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-400 font-mono cursor-not-allowed outline-none"
                                    type="text"
                                    value="#<?php echo htmlentities($cat->id); ?>"
                                    readonly
                                />
                            </div>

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
                                    value="<?php echo htmlentities($cat->CategoryName); ?>"
                                    placeholder="Enter category name"
                                    autocomplete="off"
                                    required
                                />
                                <p class="text-xs text-slate-400 mt-1.5">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    Changes will reflect across all books assigned to this category.
                                </p>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">
                                    <i class="fa fa-toggle-on mr-2" style="color:#0891b2;"></i>
                                    Category Status <span class="text-red-500">*</span>
                                </label>

                                <div class="grid sm:grid-cols-2 gap-3">

                                    <!-- Active -->
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="status" value="1"
                                               <?php echo $isActive ? 'checked' : ''; ?>
                                               class="peer sr-only" />
                                        <div class="rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 flex items-center gap-3
                                                    peer-checked:border-green-500 peer-checked:bg-green-50 transition">
                                            <div class="h-10 w-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0">
                                                <i class="fa fa-check-circle" style="color:#16a34a; font-size:1.1rem;"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-800 text-sm">Active</p>
                                                <p class="text-xs text-slate-400 mt-0.5">Visible in book forms</p>
                                            </div>
                                            <div class="ml-auto hidden peer-checked:block">
                                                <span class="inline-flex items-center gap-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                                    Selected
                                                </span>
                                            </div>
                                        </div>
                                    </label>

                                    <!-- Inactive -->
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="status" value="0"
                                               <?php echo !$isActive ? 'checked' : ''; ?>
                                               class="peer sr-only" />
                                        <div class="rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 flex items-center gap-3
                                                    peer-checked:border-slate-400 peer-checked:bg-slate-100 transition">
                                            <div class="h-10 w-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0">
                                                <i class="fa fa-ban" style="color:#94a3b8; font-size:1.1rem;"></i>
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
                                    name="update"
                                    class="flex-1 rounded-xl bg-amber-500 text-white py-3 font-semibold text-sm shadow-lg shadow-amber-500/20 hover:bg-amber-600 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-save"></i> Save Changes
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