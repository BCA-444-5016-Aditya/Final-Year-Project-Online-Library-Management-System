<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
    {   
header('location:index.php');
}
else{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Listed Books" />
    <title>LibraryHub | Browse Books</title>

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

    <?php
    $sql = "SELECT tblbooks.BookName, tblcategory.CategoryName, tblauthors.AuthorName,
                   tblbooks.ISBNNumber, tblbooks.BookPrice, tblbooks.id AS bookid,
                   tblbooks.bookImage, tblbooks.isIssued, tblbooks.bookQty,
                   COUNT(tblissuedbookdetails.id) AS issuedBooks,
                   COUNT(tblissuedbookdetails.RetrunStatus) AS returnedbook
            FROM tblbooks
            LEFT JOIN tblissuedbookdetails ON tblissuedbookdetails.BookId = tblbooks.id
            LEFT JOIN tblauthors ON tblauthors.id = tblbooks.AuthorId
            LEFT JOIN tblcategory ON tblcategory.id = tblbooks.CatId
            GROUP BY tblbooks.id";
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    $totalBooks = $query->rowCount();
    ?>

    <main class="relative min-h-screen py-12">

        <!-- Background Decorations -->
        <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute top-0 left-0 h-72 w-72 rounded-full bg-blue-200/30 blur-3xl"></div>
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-indigo-200/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-book mr-2"></i> Library Catalog
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Browse Books</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Explore all available books in the library collection.
                    </p>
                </div>

                <!-- Stats pill -->
                <div class="inline-flex items-center gap-3 rounded-2xl bg-white border border-slate-200 shadow-sm px-6 py-4 shrink-0">
                    <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center">
                        <i class="fa fa-book" style="color:#2563eb;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalBooks; ?></p>
                        <p class="text-xs text-slate-400">Total Books</p>
                    </div>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="mb-8">
                <div class="relative max-w-md">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        id="bookSearch"
                        placeholder="Search by title, author, ISBN..."
                        class="w-full rounded-xl border border-slate-300 bg-white pl-11 pr-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm"
                        onkeyup="filterBooks()"
                    />
                </div>
            </div>

            <!-- Book Grid -->
            <?php if($totalBooks > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="bookGrid">

                <?php foreach($results as $result):
                    // Available quantity calculation
                    $availableQty = ($result->issuedBooks == 0)
                        ? $result->bookQty
                        : $result->bookQty - ($result->issuedBooks - $result->returnedbook);
                    $isAvailable = $availableQty > 0;
                ?>

                <div class="book-card group bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col"
                     data-title="<?php echo strtolower(htmlentities($result->BookName)); ?>"
                     data-author="<?php echo strtolower(htmlentities($result->AuthorName)); ?>"
                     data-isbn="<?php echo strtolower(htmlentities($result->ISBNNumber)); ?>">

                    <!-- Book Cover -->
                    <div class="relative bg-gradient-to-br from-slate-100 to-blue-50 h-52 flex items-center justify-center overflow-hidden">
                        <?php if(!empty($result->bookImage) && file_exists("admin/bookimg/" . $result->bookImage)): ?>
                            <img
                                src="admin/bookimg/<?php echo htmlentities($result->bookImage); ?>"
                                alt="<?php echo htmlentities($result->BookName); ?>"
                                class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                        <?php else: ?>
                            <i class="fa fa-book" style="font-size:4rem; color:#cbd5e1;"></i>
                        <?php endif; ?>

                        <!-- Availability Badge -->
                        <div class="absolute top-3 right-3">
                            <?php if($isAvailable): ?>
                                <span class="inline-flex items-center rounded-full bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 shadow-sm">
                                    <i class="fa fa-check-circle mr-1"></i> Available
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-full bg-red-100 text-red-600 text-xs font-semibold px-3 py-1 shadow-sm">
                                    <i class="fa fa-times-circle mr-1"></i> Unavailable
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Category Badge -->
                        <?php if(!empty($result->CategoryName)): ?>
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center rounded-full bg-blue-600/90 text-white text-xs font-medium px-3 py-1">
                                <?php echo htmlentities($result->CategoryName); ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Book Details -->
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-serif font-bold text-slate-900 text-base leading-snug mb-1 line-clamp-2">
                            <?php echo htmlentities($result->BookName); ?>
                        </h3>
                        <p class="text-sm text-slate-500 mb-4">
                            <i class="fa fa-user mr-1 text-slate-400"></i>
                            <?php echo htmlentities($result->AuthorName); ?>
                        </p>

                        <!-- Info Grid -->
                        <div class="mt-auto space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">
                                    <i class="fa fa-barcode mr-1"></i> ISBN
                                </span>
                                <span class="font-medium text-slate-700 font-mono">
                                    <?php echo htmlentities($result->ISBNNumber); ?>
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">
                                    <i class="fa fa-cubes mr-1"></i> Total Qty
                                </span>
                                <span class="font-medium text-slate-700">
                                    <?php echo htmlentities($result->bookQty); ?>
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">
                                    <i class="fa fa-check mr-1"></i> Available
                                </span>
                                <span class="font-semibold <?php echo $isAvailable ? 'text-green-600' : 'text-red-500'; ?>">
                                    <?php echo $availableQty; ?> / <?php echo htmlentities($result->bookQty); ?>
                                </span>
                            </div>

                            <!-- Availability Bar -->
                            <div class="mt-3">
                                <?php
                                    $pct = ($result->bookQty > 0)
                                        ? round(($availableQty / $result->bookQty) * 100)
                                        : 0;
                                    $barColor = $pct > 50 ? 'bg-green-500' : ($pct > 0 ? 'bg-amber-400' : 'bg-red-400');
                                ?>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs text-slate-400">Availability</span>
                                    <span class="text-xs font-semibold text-slate-600"><?php echo $pct; ?>%</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full <?php echo $barColor; ?> transition-all duration-500"
                                         style="width: <?php echo $pct; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <?php endforeach; ?>

            </div>

            <!-- No Results State (shown by JS when search has no matches) -->
            <div id="noResults" class="hidden text-center py-20">
                <div class="inline-flex items-center justify-center h-20 w-20 rounded-2xl bg-slate-100 mb-4">
                    <i class="fa fa-search" style="font-size:2rem; color:#94a3b8;"></i>
                </div>
                <h3 class="font-serif text-xl font-bold text-slate-700">No books found</h3>
                <p class="text-slate-400 text-sm mt-1">Try a different search term.</p>
            </div>

            <?php else: ?>
            <!-- Empty State -->
            <div class="text-center py-24">
                <div class="inline-flex items-center justify-center h-24 w-24 rounded-3xl bg-blue-50 mb-6 mx-auto">
                    <i class="fa fa-book" style="font-size:2.5rem; color:#2563eb;"></i>
                </div>
                <h3 class="font-serif text-2xl font-bold text-slate-700">No Books Listed Yet</h3>
                <p class="text-slate-400 mt-2 text-sm">The library catalog is currently empty. Check back soon!</p>
                <a href="dashboard.php"
                   class="mt-6 inline-flex items-center rounded-xl bg-blue-600 text-white px-6 py-3 font-semibold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-600/20">
                    <i class="fa fa-arrow-left mr-2"></i> Back to Dashboard
                </a>
            </div>
            <?php endif; ?>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/custom.js"></script>

    <script>
        function filterBooks() {
            const term = document.getElementById('bookSearch').value.toLowerCase();
            const cards = document.querySelectorAll('.book-card');
            let visible = 0;

            cards.forEach(card => {
                const title  = card.dataset.title  || '';
                const author = card.dataset.author  || '';
                const isbn   = card.dataset.isbn    || '';
                const match  = title.includes(term) || author.includes(term) || isbn.includes(term);
                card.style.display = match ? '' : 'none';
                if(match) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
    </script>

</body>
</html>
<?php } ?>