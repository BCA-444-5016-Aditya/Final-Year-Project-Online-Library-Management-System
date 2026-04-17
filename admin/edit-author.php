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
$athrid  = intval($_GET['athrid']);
$author  = $_POST['author'];
$sql     = "UPDATE tblauthors SET AuthorName=:author WHERE id=:athrid";
$query   = $dbh->prepare($sql);
$query->bindParam(':author', $author, PDO::PARAM_STR);
$query->bindParam(':athrid', $athrid, PDO::PARAM_STR);
$query->execute();
$_SESSION['updatemsg'] = "Author updated successfully.";
header('location:manage-authors.php');
exit();
}

// Fetch author
$athrid = intval($_GET['athrid']);
$sql    = "SELECT * FROM tblauthors WHERE id=:athrid";
$query  = $dbh->prepare($sql);
$query->bindParam(':athrid', $athrid, PDO::PARAM_STR);
$query->execute();
$author = $query->fetch(PDO::FETCH_OBJ);

if(!$author) {
    header('location:manage-authors.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Edit Author" />
    <title>LibraryHub | Edit Author</title>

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
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-slate-400/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-slate-200/30 blur-3xl"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-green-100 text-green-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-user mr-2"></i> Author Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Edit Author</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Updating details for
                        <span class="font-semibold text-slate-700">"<?php echo htmlentities($author->AuthorName); ?>"</span>
                    </p>
                </div>
                <a href="manage-authors.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Authors
                </a>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left: Author Info Card -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Avatar Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-green-600 to-emerald-700 text-white p-7 shadow-xl text-center">
                        <div class="inline-flex items-center justify-center h-20 w-20 rounded-2xl bg-white/20 mb-4 mx-auto">
                            <i class="fa fa-user" style="font-size:2.2rem; color:rgba(255,255,255,0.9);"></i>
                        </div>
                        <h3 class="font-serif text-lg font-bold">
                            <?php echo htmlentities($author->AuthorName); ?>
                        </h3>
                        <p class="text-green-200 text-xs mt-1">Author ID #<?php echo htmlentities($author->id); ?></p>
                    </div>

                    <!-- Tips Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            Quick Notes
                        </h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-info-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Author names are linked to all their books
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-info-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Changes will reflect across the catalog
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-info-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Use full name for best display results
                            </li>
                        </ul>

                        <!-- Quick links -->
                        <div class="mt-5 pt-5 border-t border-slate-100 space-y-2">
                            <a href="manage-authors.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-green-50 transition group">
                                <i class="fa fa-list" style="color:#16a34a; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-green-700">All Authors</span>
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
                                <i class="fa fa-edit" style="color:#16a34a;"></i>
                                Update Author Name
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Edit the author's name below and save your changes.
                            </p>
                        </div>

                        <form role="form" method="post" class="space-y-6">

                            <!-- Author ID (read-only) -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-hashtag mr-2" style="color:#94a3b8;"></i>
                                    Author ID
                                    <span class="ml-2 text-xs font-normal text-slate-400 bg-slate-100 rounded-full px-2 py-0.5">
                                        <i class="fa fa-lock mr-1"></i>Read only
                                    </span>
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-400 font-mono cursor-not-allowed outline-none"
                                    type="text"
                                    value="#<?php echo htmlentities($author->id); ?>"
                                    readonly
                                />
                            </div>

                            <!-- Author Name -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-user mr-2" style="color:#16a34a;"></i>
                                    Author Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-green-100 focus:border-green-500 transition"
                                    type="text"
                                    name="author"
                                    value="<?php echo htmlentities($author->AuthorName); ?>"
                                    placeholder="Enter full author name"
                                    required
                                    autocomplete="off"
                                />
                                <p class="text-xs text-slate-400 mt-1.5">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    This name appears on all books assigned to this author.
                                </p>
                            </div>

                            <!-- Buttons -->
                            <div class="border-t border-slate-100 pt-5 flex flex-col sm:flex-row gap-3">
                                <button
                                    type="submit"
                                    name="update"
                                    class="flex-1 rounded-xl bg-green-600 text-white py-3 font-semibold text-sm shadow-lg shadow-green-600/20 hover:bg-green-700 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-save"></i> Save Changes
                                </button>
                                <a href="manage-authors.php" style="text-decoration:none;"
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