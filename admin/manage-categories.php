<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

if(isset($_GET['del']))
{
$id  = $_GET['del'];
$sql = "DELETE FROM tblcategory WHERE id=:id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $id, PDO::PARAM_STR);
$query->execute();
$_SESSION['delmsg'] = "Category deleted successfully.";
header('location:manage-categories.php');
exit();
}

// Fetch all categories
$sql   = "SELECT * FROM tblcategory ORDER BY id DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results    = $query->fetchAll(PDO::FETCH_OBJ);
$totalCats  = $query->rowCount();

// Summary counts
$activeCount   = 0;
$inactiveCount = 0;
foreach($results as $r) {
    if($r->Status == 1) $activeCount++;
    else $inactiveCount++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Manage Categories" />
    <title>LibraryHub | Manage Categories</title>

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

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-cyan-100 text-cyan-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-tags mr-2"></i> Category Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Manage Categories</h1>
                    <p class="mt-1 text-slate-500 text-sm">Add, edit or remove book categories from the library system.</p>
                </div>

                <!-- Add Category + Count -->
                <div class="flex items-center gap-3 shrink-0">
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm px-5 py-3 text-center">
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalCats; ?></p>
                        <p class="text-xs text-slate-400">Total</p>
                    </div>
                    <a href="add-category.php" style="text-decoration:none;"
                       class="inline-flex items-center gap-2 rounded-2xl bg-slate-800 text-white px-5 py-3 font-semibold text-sm hover:bg-slate-900 transition shadow-lg shadow-slate-800/20">
                        <i class="fa fa-plus-circle"></i> Add Category
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            <?php foreach(['delmsg','msg','updatemsg','error'] as $key):
                if(!empty($_SESSION[$key])):
                $isError = $key === 'error';
            ?>
            <div class="mb-4 flex items-start gap-3 rounded-2xl <?php echo $isError ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200'; ?> border px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl <?php echo $isError ? 'bg-red-100' : 'bg-green-100'; ?> flex items-center justify-center shrink-0">
                    <i class="fa fa-<?php echo $isError ? 'times-circle' : 'check-circle'; ?>"
                       style="color:<?php echo $isError ? '#e11d48' : '#16a34a'; ?>;"></i>
                </div>
                <div>
                    <p class="font-semibold <?php echo $isError ? 'text-red-700' : 'text-green-700'; ?> text-sm">
                        <?php echo $isError ? 'Error' : 'Success'; ?>
                    </p>
                    <p class="<?php echo $isError ? 'text-red-600' : 'text-green-600'; ?> text-sm mt-0.5">
                        <?php echo htmlentities($_SESSION[$key]); ?>
                    </p>
                </div>
            </div>
            <?php $_SESSION[$key] = ''; endif; endforeach; ?>

            <!-- Summary Cards -->
            <div class="grid grid-cols-3 gap-5 mb-8">

                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-cyan-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-tags" style="color:#0891b2; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalCats; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Total Categories</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-green-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-check-circle" style="color:#16a34a; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $activeCount; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Active</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">
                        <i class="fa fa-ban" style="color:#94a3b8; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $inactiveCount; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Inactive</p>
                    </div>
                </div>

            </div>

            <!-- Search + Filter Bar -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <div class="relative flex-1 max-w-sm">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        id="catSearch"
                        placeholder="Search categories..."
                        onkeyup="filterRows()"
                        class="w-full rounded-xl border border-slate-300 bg-white pl-11 pr-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-cyan-100 focus:border-cyan-500 transition shadow-sm"
                    />
                </div>
                <select id="statusFilter" onchange="filterRows()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-cyan-100 focus:border-cyan-500 transition shadow-sm">
                    <option value="all">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <!-- Table Card -->
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">

                <!-- Table Header Bar -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i class="fa fa-list" style="color:#0891b2;"></i> Categories Listing
                    </h2>
                    <span class="text-xs text-slate-400">
                        <?php echo $totalCats; ?> categor<?php echo $totalCats != 1 ? 'ies' : 'y'; ?>
                    </span>
                </div>

                <?php if($totalCats > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-left">
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">#</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Category Name</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Created</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Last Updated</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php $cnt = 1; foreach($results as $result):
                                $isActive = $result->Status == 1;
                            ?>
                            <tr class="cat-row hover:bg-slate-50 transition"
                                data-status="<?php echo $isActive ? 'active' : 'inactive'; ?>"
                                data-name="<?php echo strtolower(htmlentities($result->CategoryName)); ?>">

                                <!-- # -->
                                <td class="px-5 py-4 text-slate-400 font-medium"><?php echo $cnt; ?></td>

                                <!-- Category Name -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-xl <?php echo $isActive ? 'bg-cyan-50' : 'bg-slate-100'; ?> flex items-center justify-center shrink-0">
                                            <i class="fa fa-tag" style="color:<?php echo $isActive ? '#0891b2' : '#94a3b8'; ?>; font-size:0.85rem;"></i>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-sm">
                                            <?php echo htmlentities($result->CategoryName); ?>
                                        </p>
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="px-5 py-4">
                                    <?php if($isActive): ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                            Active
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Created -->
                                <td class="px-5 py-4 text-slate-600 text-sm">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa fa-calendar" style="color:#94a3b8; font-size:0.7rem;"></i>
                                        <?php echo htmlentities($result->CreationDate); ?>
                                    </div>
                                </td>

                                <!-- Updated -->
                                <td class="px-5 py-4 text-slate-600 text-sm">
                                    <?php if(!empty($result->UpdationDate)): ?>
                                        <div class="flex items-center gap-1.5">
                                            <i class="fa fa-refresh" style="color:#94a3b8; font-size:0.7rem;"></i>
                                            <?php echo htmlentities($result->UpdationDate); ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-slate-300 text-xs">—</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="edit-category.php?catid=<?php echo htmlentities($result->id); ?>"
                                           style="text-decoration:none;"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-50 text-cyan-700 hover:bg-cyan-100 px-3 py-2 text-xs font-semibold transition">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a href="manage-categories.php?del=<?php echo htmlentities($result->id); ?>"
                                           style="text-decoration:none;"
                                           onclick="return confirmDelete('<?php echo htmlentities($result->CategoryName); ?>')"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 px-3 py-2 text-xs font-semibold transition">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>

                            </tr>
                            <?php $cnt++; endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- No Search Results -->
                <div id="noResults" class="hidden text-center py-14">
                    <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-slate-100 mb-3 mx-auto">
                        <i class="fa fa-search" style="font-size:1.5rem; color:#94a3b8;"></i>
                    </div>
                    <p class="font-semibold text-slate-600">No matching categories</p>
                    <p class="text-slate-400 text-sm mt-1">Try a different search or filter.</p>
                </div>

                <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-24 px-6">
                    <div class="inline-flex items-center justify-center h-24 w-24 rounded-3xl bg-cyan-50 mb-6 mx-auto">
                        <i class="fa fa-tags" style="font-size:2.5rem; color:#0891b2;"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-slate-700">No Categories Yet</h3>
                    <p class="text-slate-400 mt-2 text-sm max-w-xs mx-auto">
                        Start organizing your library by adding book categories.
                    </p>
                    <a href="add-category.php" style="text-decoration:none;"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-slate-800 text-white px-6 py-3 font-semibold text-sm hover:bg-slate-900 transition shadow-lg">
                        <i class="fa fa-plus-circle"></i> Add First Category
                    </a>
                </div>
                <?php endif; ?>

            </div>

            <!-- Back to Dashboard -->
            <div class="mt-6 text-center">
                <a href="dashboard.php" style="text-decoration:none;"
                   class="inline-flex items-center text-sm text-slate-500 hover:text-slate-800 transition font-medium">
                    <i class="fa fa-arrow-left mr-2"></i> Back to Dashboard
                </a>
            </div>

        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center">
            <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-red-100 mb-4 mx-auto">
                <i class="fa fa-trash" style="font-size:1.5rem; color:#e11d48;"></i>
            </div>
            <h3 class="font-serif text-xl font-bold text-slate-900 mb-2">Delete Category?</h3>
            <p class="text-slate-500 text-sm mb-1">You are about to delete:</p>
            <p class="font-semibold text-slate-800 text-sm mb-3" id="deleteCatName"></p>
            <p class="text-xs text-red-500 mb-6">
                <i class="fa fa-exclamation-triangle mr-1"></i>
                This may affect books assigned to this category.
            </p>
            <div class="flex gap-3">
                <button onclick="closeModal()"
                    class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition">
                    Cancel
                </button>
                <a id="confirmDeleteBtn" href="#" style="text-decoration:none;"
                   class="flex-1 rounded-xl bg-red-600 text-white py-3 font-semibold text-sm hover:bg-red-700 transition flex items-center justify-center gap-2">
                    <i class="fa fa-trash"></i> Delete
                </a>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>

    <script src="../assets/js/jquery-1.10.2.js"></script>
    <script src="../assets/js/bootstrap.js"></script>
    <script src="../assets/js/custom.js"></script>

    <script>
        // Delete modal
        function confirmDelete(catName) {
            document.getElementById('deleteCatName').textContent = '"' + catName + '"';
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return false;
        }

        function closeModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Wire confirm button href
        document.querySelectorAll('a[onclick]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                document.getElementById('confirmDeleteBtn').setAttribute('href', href);
            });
        });

        // Close on backdrop click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if(e.target === this) closeModal();
        });

        // Live search + filter
        function filterRows() {
            const term   = document.getElementById('catSearch').value.toLowerCase();
            const status = document.getElementById('statusFilter').value;
            const rows   = document.querySelectorAll('.cat-row');
            let visible  = 0;

            rows.forEach(row => {
                const nameMatch  = row.dataset.name.includes(term);
                const statMatch  = status === 'all' || row.dataset.status === status;
                const show = nameMatch && statMatch;
                row.style.display = show ? '' : 'none';
                if(show) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
    </script>

</body>
</html>
<?php } ?>