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
$id=$_GET['del'];
$sql = "DELETE FROM tblbooks WHERE id=:id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $id, PDO::PARAM_STR);
$query->execute();
$_SESSION['delmsg'] = "Book deleted successfully.";
header('location:manage-books.php');
exit();
}

// Fetch all books
$sql = "SELECT tblbooks.BookName, tblcategory.CategoryName, tblauthors.AuthorName,
               tblbooks.ISBNNumber, tblbooks.BookPrice, tblbooks.id AS bookid,
               tblbooks.bookImage
        FROM tblbooks
        JOIN tblcategory ON tblcategory.id = tblbooks.CatId
        JOIN tblauthors  ON tblauthors.id  = tblbooks.AuthorId";
$query = $dbh->prepare($sql);
$query->execute();
$results   = $query->fetchAll(PDO::FETCH_OBJ);
$totalBooks = $query->rowCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Manage Books" />
    <title>LibraryHub | Manage Books</title>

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

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-book mr-2"></i> Book Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Manage Books</h1>
                    <p class="mt-1 text-slate-500 text-sm">View, edit or remove books from the library catalog.</p>
                </div>

                <!-- Add Book Button + Total Count -->
                <div class="flex items-center gap-3 shrink-0">
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm px-5 py-3 text-center">
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalBooks; ?></p>
                        <p class="text-xs text-slate-400">Total Books</p>
                    </div>
                    <a href="add-book.php" style="text-decoration:none;"
                       class="inline-flex items-center gap-2 rounded-2xl bg-slate-800 text-white px-5 py-3 font-semibold text-sm hover:bg-slate-900 transition shadow-lg shadow-slate-800/20">
                        <i class="fa fa-plus-circle"></i> Add New Book
                    </a>
                </div>
            </div>

            <!-- Success / Delete Message -->
            <?php if(!empty($_SESSION['delmsg'])): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-green-50 border border-green-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                    <i class="fa fa-check-circle" style="color:#16a34a;"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-700 text-sm">Success</p>
                    <p class="text-green-600 text-sm mt-0.5"><?php echo htmlentities($_SESSION['delmsg']); ?></p>
                </div>
            </div>
            <?php unset($_SESSION['delmsg']); endif; ?>

            <!-- Search Bar -->
            <div class="mb-6">
                <div class="relative max-w-md">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        id="bookSearch"
                        placeholder="Search by title, author, category, ISBN..."
                        onkeyup="filterRows()"
                        class="w-full rounded-xl border border-slate-300 bg-white pl-11 pr-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm"
                    />
                </div>
            </div>

            <!-- Table Card -->
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">

                <!-- Table Header Bar -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i class="fa fa-list" style="color:#2563eb;"></i> Books Listing
                    </h2>
                    <span class="text-xs text-slate-400">
                        <?php echo $totalBooks; ?> book<?php echo $totalBooks != 1 ? 's' : ''; ?> found
                    </span>
                </div>

                <?php if($totalBooks > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="booksTable">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-left">
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">#</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Book</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Category</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Author</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">ISBN</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Price</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php $cnt = 1; foreach($results as $result): ?>
                            <tr class="book-row hover:bg-slate-50 transition"
                                data-name="<?php echo strtolower(htmlentities($result->BookName)); ?>"
                                data-category="<?php echo strtolower(htmlentities($result->CategoryName)); ?>"
                                data-author="<?php echo strtolower(htmlentities($result->AuthorName)); ?>"
                                data-isbn="<?php echo strtolower(htmlentities($result->ISBNNumber)); ?>">

                                <!-- # -->
                                <td class="px-5 py-4 text-slate-400 font-medium text-sm">
                                    <?php echo $cnt; ?>
                                </td>

                                <!-- Book (image + name) -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="h-14 w-11 rounded-xl overflow-hidden bg-slate-100 flex items-center justify-center shrink-0 border border-slate-200">
                                            <?php if(!empty($result->bookImage) && file_exists("bookimg/" . $result->bookImage)): ?>
                                                <img src="bookimg/<?php echo htmlentities($result->bookImage); ?>"
                                                     alt="<?php echo htmlentities($result->BookName); ?>"
                                                     class="h-full w-full object-cover" />
                                            <?php else: ?>
                                                <i class="fa fa-book" style="color:#cbd5e1; font-size:1.25rem;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800 leading-snug max-w-xs">
                                                <?php echo htmlentities($result->BookName); ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Category -->
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 text-xs font-medium px-3 py-1">
                                        <i class="fa fa-tag mr-1" style="font-size:0.65rem;"></i>
                                        <?php echo htmlentities($result->CategoryName); ?>
                                    </span>
                                </td>

                                <!-- Author -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2 text-slate-600 text-sm">
                                        <i class="fa fa-user" style="color:#94a3b8; font-size:0.75rem;"></i>
                                        <?php echo htmlentities($result->AuthorName); ?>
                                    </div>
                                </td>

                                <!-- ISBN -->
                                <td class="px-5 py-4 font-mono text-xs text-slate-500">
                                    <?php echo htmlentities($result->ISBNNumber); ?>
                                </td>

                                <!-- Price -->
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full bg-green-50 text-green-700 text-xs font-semibold px-3 py-1">
                                        <i class="fa fa-inr mr-1" style="font-size:0.65rem;"></i>
                                        <?php echo htmlentities($result->BookPrice); ?>
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="edit-book.php?bookid=<?php echo htmlentities($result->bookid); ?>"
                                           style="text-decoration:none;"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-2 text-xs font-semibold transition">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a href="manage-books.php?del=<?php echo htmlentities($result->bookid); ?>"
                                           style="text-decoration:none;"
                                           onclick="return confirmDelete('<?php echo htmlentities($result->BookName); ?>')"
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

                <!-- No Search Results (JS toggle) -->
                <div id="noResults" class="hidden text-center py-14">
                    <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-slate-100 mb-3 mx-auto">
                        <i class="fa fa-search" style="font-size:1.5rem; color:#94a3b8;"></i>
                    </div>
                    <p class="font-semibold text-slate-600">No books match your search</p>
                    <p class="text-slate-400 text-sm mt-1">Try a different keyword.</p>
                </div>

                <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-24 px-6">
                    <div class="inline-flex items-center justify-center h-24 w-24 rounded-3xl bg-blue-50 mb-6 mx-auto">
                        <i class="fa fa-book" style="font-size:2.5rem; color:#2563eb;"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-slate-700">No Books Added Yet</h3>
                    <p class="text-slate-400 mt-2 text-sm max-w-xs mx-auto">
                        Start building your catalog by adding the first book.
                    </p>
                    <a href="add-book.php" style="text-decoration:none;"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-slate-800 text-white px-6 py-3 font-semibold text-sm hover:bg-slate-900 transition shadow-lg">
                        <i class="fa fa-plus-circle"></i> Add First Book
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
            <h3 class="font-serif text-xl font-bold text-slate-900 mb-2">Delete Book?</h3>
            <p class="text-slate-500 text-sm mb-1">You are about to delete:</p>
            <p class="font-semibold text-slate-800 text-sm mb-5" id="deleteBookName"></p>
            <p class="text-xs text-red-500 mb-6">This action cannot be undone.</p>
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
        // Custom delete confirmation modal
        function confirmDelete(bookName) {
            document.getElementById('deleteBookName').textContent = '"' + bookName + '"';
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return false; // prevent default link navigation
        }

        function closeModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Wire up the confirm button's href dynamically
        document.querySelectorAll('a[onclick]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                document.getElementById('confirmDeleteBtn').setAttribute('href', href);
            });
        });

        // Close modal on backdrop click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // Live search filter
        function filterRows() {
            const term  = document.getElementById('bookSearch').value.toLowerCase();
            const rows  = document.querySelectorAll('.book-row');
            let visible = 0;

            rows.forEach(row => {
                const match =
                    row.dataset.name.includes(term)     ||
                    row.dataset.category.includes(term) ||
                    row.dataset.author.includes(term)   ||
                    row.dataset.isbn.includes(term);

                row.style.display = match ? '' : 'none';
                if(match) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
    </script>

</body>
</html>
<?php } ?>