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
$author = trim($_POST['author']);
$sql    = "INSERT INTO tblauthors(AuthorName) VALUES(:author)";
$query  = $dbh->prepare($sql);
$query->bindParam(':author', $author, PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId) {
    $_SESSION['msg'] = "Author \"" . htmlspecialchars($author) . "\" added successfully.";
    header('location:manage-authors.php');
} else {
    $_SESSION['error'] = "Something went wrong. Please try again.";
    header('location:manage-authors.php');
}
exit();
}

// Fetch recent authors for preview
$sqlRecent = "SELECT * FROM tblauthors ORDER BY id DESC LIMIT 5";
$qRecent   = $dbh->prepare($sqlRecent);
$qRecent->execute();
$recentAuthors = $qRecent->fetchAll(PDO::FETCH_OBJ);

// Total authors count
$sqlCount = "SELECT COUNT(id) as total FROM tblauthors";
$qCount   = $dbh->prepare($sqlCount);
$qCount->execute();
$countRow    = $qCount->fetch(PDO::FETCH_OBJ);
$totalAuthors = $countRow->total ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Add Author" />
    <title>LibraryHub | Add Author</title>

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
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-green-200/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-slate-200/30 blur-3xl"></div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-green-100 text-green-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-plus-circle mr-2"></i> Author Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Add New Author</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Register a new author to assign them to books in the catalog.
                    </p>
                </div>
                <a href="manage-authors.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Authors
                </a>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left: Info + Recent Authors -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Icon Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-green-600 to-emerald-700 text-white p-7 shadow-xl">
                        <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-white/20 mb-4 mx-auto">
                            <i class="fa fa-user" style="font-size:1.8rem;"></i>
                        </div>
                        <h3 class="font-serif text-lg font-bold">New Author</h3>
                        <p class="text-green-100 text-sm mt-2 leading-relaxed">
                            Authors are linked to books in the catalog. Add them here before assigning books.
                        </p>

                        <!-- Author Count -->
                        <div class="mt-5 rounded-xl bg-white/15 px-4 py-3 flex items-center gap-3">
                            <div class="h-9 w-9 rounded-lg bg-white/20 flex items-center justify-center shrink-0">
                                <i class="fa fa-users" style="font-size:0.9rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-green-200">Total Authors</p>
                                <p class="text-xl font-bold"><?php echo $totalAuthors; ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Tips Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            Quick Tips
                        </h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Use the author's full official name
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Check for duplicates before adding
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Authors appear in all book forms
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                You can edit names from manage authors
                            </li>
                        </ul>

                        <!-- Quick Links -->
                        <div class="mt-5 pt-5 border-t border-slate-100 space-y-2">
                            <a href="manage-authors.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-green-50 transition group">
                                <i class="fa fa-list" style="color:#16a34a; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-green-700">Manage Authors</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                            <a href="add-book.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-blue-50 transition group">
                                <i class="fa fa-book" style="color:#2563eb; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-blue-700">Add a Book</span>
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

                    <!-- Recently Added Authors -->
                    <?php if(count($recentAuthors) > 0): ?>
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            <i class="fa fa-clock-o mr-2" style="color:#16a34a;"></i>
                            Recently Added
                        </h4>
                        <ul class="space-y-3">
                            <?php foreach($recentAuthors as $ra): ?>
                            <li class="flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-green-50 flex items-center justify-center shrink-0">
                                    <i class="fa fa-user" style="color:#16a34a; font-size:0.75rem;"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-slate-700 truncate">
                                        <?php echo htmlentities($ra->AuthorName); ?>
                                    </p>
                                    <p class="text-xs text-slate-400 font-mono">ID #<?php echo htmlentities($ra->id); ?></p>
                                </div>
                                <a href="edit-author.php?athrid=<?php echo htmlentities($ra->id); ?>"
                                   style="text-decoration:none;"
                                   class="text-xs text-green-600 hover:text-green-800 font-medium shrink-0">
                                    Edit
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                </div>

                <!-- Right: Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-user-plus" style="color:#16a34a;"></i>
                                Author Information
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Enter the author's full name to add them to the library system.
                            </p>
                        </div>

                        <form role="form" method="post" class="space-y-6">

                            <!-- Author Name -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-user mr-2" style="color:#16a34a;"></i>
                                    Author Full Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-green-100 focus:border-green-500 transition"
                                    type="text"
                                    name="author"
                                    id="authorName"
                                    placeholder="e.g. J.K. Rowling, George Orwell, Yuval Noah Harari..."
                                    autocomplete="off"
                                    oninput="updatePreview(this.value)"
                                    required
                                />
                                <p class="text-xs text-slate-400 mt-1.5">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    This name will appear in book forms and the library catalog.
                                </p>
                            </div>

                            <!-- Live Preview -->
                            <div id="authorPreview" class="hidden rounded-2xl bg-green-50 border border-green-200 p-4">
                                <p class="text-xs font-semibold text-green-700 uppercase tracking-wide mb-3">
                                    <i class="fa fa-eye mr-1"></i> Preview
                                </p>
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shrink-0 shadow-sm">
                                        <i class="fa fa-user" style="color:white; font-size:1.1rem;"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800" id="previewName">—</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Will be added as a new author</p>
                                    </div>
                                    <span class="ml-auto inline-flex items-center gap-1.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 shrink-0">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        New
                                    </span>
                                </div>
                            </div>

                            <!-- Divider + Buttons -->
                            <div class="border-t border-slate-100 pt-5 flex flex-col sm:flex-row gap-3">
                                <button
                                    type="submit"
                                    name="create"
                                    class="flex-1 rounded-xl bg-green-600 text-white py-3 font-semibold text-sm shadow-lg shadow-green-600/20 hover:bg-green-700 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-user-plus"></i> Add Author
                                </button>
                                <a href="manage-authors.php" style="text-decoration:none;"
                                   class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition flex items-center justify-center gap-2">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>

                        </form>
                    </div>

                    <!-- What Happens Next Card -->
                    <div class="mt-5 rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            What Happens Next?
                        </h4>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="flex items-start gap-3">
                                <div class="h-9 w-9 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                                    <i class="fa fa-check" style="color:#16a34a; font-size:0.8rem;"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">Author Saved</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Added to the authors database</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="h-9 w-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                    <i class="fa fa-book" style="color:#2563eb; font-size:0.8rem;"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">Appears in Books</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Available in Add/Edit Book forms</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="h-9 w-9 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                                    <i class="fa fa-search" style="color:#4f46e5; font-size:0.8rem;"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">Searchable</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Students can search by author</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script>
        // Live preview as user types
        function updatePreview(val) {
            const preview  = document.getElementById('authorPreview');
            const nameEl   = document.getElementById('previewName');
            const trimmed  = val.trim();
            if(trimmed.length > 0) {
                nameEl.textContent = trimmed;
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }
    </script>

</body>
</html>
<?php } ?>