<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
    {   
header('location:index.php');
}
else{

$sid = $_SESSION['stdid'];
$sql = "SELECT tblbooks.BookName, tblbooks.ISBNNumber,
               tblissuedbookdetails.IssuesDate, tblissuedbookdetails.ReturnDate,
               tblissuedbookdetails.id as rid, tblissuedbookdetails.fine,
               tblissuedbookdetails.RetrunStatus
        FROM tblissuedbookdetails
        JOIN tblstudents ON tblstudents.StudentId = tblissuedbookdetails.StudentId
        JOIN tblbooks ON tblbooks.id = tblissuedbookdetails.BookId
        WHERE tblstudents.StudentId = :sid
        ORDER BY tblissuedbookdetails.id DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':sid', $sid, PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$totalIssued  = $query->rowCount();

// Summary counts
$returned  = 0;
$pending   = 0;
$totalFine = 0;
foreach($results as $r) {
    if(!empty($r->ReturnDate)) $returned++;
    else $pending++;
    $totalFine += (float)$r->fine;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Issued Books" />
    <title>LibraryHub | My Issued Books</title>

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
            <div class="absolute top-0 left-0 h-72 w-72 rounded-full bg-blue-200/30 blur-3xl"></div>
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-indigo-200/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8">
                <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-4 py-1 text-sm font-medium mb-3">
                    <i class="fa fa-list-alt mr-2"></i> Borrowing History
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">My Issued Books</h1>
                <p class="mt-1 text-slate-500 text-sm">A complete record of all books issued to your account.</p>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">

                <!-- Total Issued -->
                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-book" style="color:#2563eb; font-size:1.25rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalIssued; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Total Issued</p>
                    </div>
                </div>

                <!-- Returned -->
                <div class="rounded-2xl bg-white border border-green-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-check-circle" style="color:#16a34a; font-size:1.25rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $returned; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Returned</p>
                    </div>
                </div>

                <!-- Pending -->
                <div class="rounded-2xl bg-white border border-amber-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-clock-o" style="color:#f59e0b; font-size:1.25rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $pending; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Pending Return</p>
                    </div>
                </div>

                <!-- Total Fine -->
                <div class="rounded-2xl bg-white border border-red-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-inr" style="color:#e11d48; font-size:1.25rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900">&#8377;<?php echo number_format($totalFine, 2); ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Total Fine</p>
                    </div>
                </div>

            </div>

            <!-- Search + Filter Bar -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <div class="relative flex-1 max-w-sm">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        id="bookSearch"
                        placeholder="Search by book name or ISBN..."
                        onkeyup="filterRows()"
                        class="w-full rounded-xl border border-slate-300 bg-white pl-11 pr-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm"
                    />
                </div>

                <select id="statusFilter" onchange="filterRows()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm">
                    <option value="all">All Status</option>
                    <option value="pending">Pending Return</option>
                    <option value="returned">Returned</option>
                </select>
            </div>

            <!-- Table Card -->
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">

                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i class="fa fa-table" style="color:#2563eb;"></i> Issued Book Records
                    </h2>
                    <span class="text-xs text-slate-400"><?php echo $totalIssued; ?> record<?php echo $totalIssued != 1 ? 's' : ''; ?> found</span>
                </div>

                <?php if($totalIssued > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="issuedTable">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-left">
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">#</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Book Name</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">ISBN</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Issue Date</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Return Date</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Fine (INR)</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php $cnt = 1; foreach($results as $result):
                                $isReturned = !empty($result->ReturnDate);
                                $hasFine    = (float)$result->fine > 0;
                            ?>
                            <tr class="table-row hover:bg-slate-50 transition"
                                data-status="<?php echo $isReturned ? 'returned' : 'pending'; ?>"
                                data-name="<?php echo strtolower(htmlentities($result->BookName)); ?>"
                                data-isbn="<?php echo strtolower(htmlentities($result->ISBNNumber)); ?>">

                                <!-- # -->
                                <td class="px-5 py-4 text-slate-400 font-medium"><?php echo $cnt; ?></td>

                                <!-- Book Name -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                            <i class="fa fa-book" style="color:#2563eb; font-size:0.9rem;"></i>
                                        </div>
                                        <span class="font-medium text-slate-800">
                                            <?php echo htmlentities($result->BookName); ?>
                                        </span>
                                    </div>
                                </td>

                                <!-- ISBN -->
                                <td class="px-5 py-4 font-mono text-xs text-slate-500">
                                    <?php echo htmlentities($result->ISBNNumber); ?>
                                </td>

                                <!-- Issue Date -->
                                <td class="px-5 py-4 text-slate-600">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa fa-calendar text-slate-400" style="font-size:0.75rem;"></i>
                                        <?php echo htmlentities($result->IssuesDate); ?>
                                    </div>
                                </td>

                                <!-- Return Date -->
                                <td class="px-5 py-4">
                                    <?php if($isReturned): ?>
                                        <div class="flex items-center gap-1.5 text-slate-600">
                                            <i class="fa fa-calendar-check-o text-green-500" style="font-size:0.75rem;"></i>
                                            <?php echo htmlentities($result->ReturnDate); ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-1">
                                            <i class="fa fa-clock-o"></i> Not Returned
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Fine -->
                                <td class="px-5 py-4">
                                    <?php if($hasFine): ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-red-100 text-red-600 text-xs font-semibold px-3 py-1">
                                            <i class="fa fa-exclamation-circle"></i>
                                            &#8377;<?php echo number_format((float)$result->fine, 2); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-green-100 text-green-600 text-xs font-semibold px-3 py-1">
                                            <i class="fa fa-check"></i> No Fine
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td class="px-5 py-4">
                                    <?php if($isReturned): ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Returned
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                                        </span>
                                    <?php endif; ?>
                                </td>

                            </tr>
                            <?php $cnt++; endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- No Results (JS toggle) -->
                <div id="noResults" class="hidden text-center py-14">
                    <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-slate-100 mb-3 mx-auto">
                        <i class="fa fa-search" style="font-size:1.5rem; color:#94a3b8;"></i>
                    </div>
                    <p class="font-semibold text-slate-600">No matching records</p>
                    <p class="text-slate-400 text-sm mt-1">Try a different search or filter.</p>
                </div>

                <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-20 px-6">
                    <div class="inline-flex items-center justify-center h-20 w-20 rounded-3xl bg-blue-50 mb-5 mx-auto">
                        <i class="fa fa-book" style="font-size:2rem; color:#2563eb;"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-slate-700">No Books Issued Yet</h3>
                    <p class="text-slate-400 text-sm mt-2 max-w-xs mx-auto">
                        You haven't borrowed any books yet. Browse the catalog to get started.
                    </p>
                    <a href="listed-books.php"
                       class="mt-6 inline-flex items-center rounded-xl bg-blue-600 text-white px-6 py-3 font-semibold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-600/20">
                        <i class="fa fa-search mr-2"></i> Browse Books
                    </a>
                </div>
                <?php endif; ?>

            </div>

            <!-- Back Link -->
            <div class="mt-6 text-center">
                <a href="dashboard.php" class="inline-flex items-center text-sm text-slate-500 hover:text-blue-600 transition font-medium">
                    <i class="fa fa-arrow-left mr-2"></i> Back to Dashboard
                </a>
            </div>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script>
        function filterRows() {
            const term   = document.getElementById('bookSearch').value.toLowerCase();
            const status = document.getElementById('statusFilter').value;
            const rows   = document.querySelectorAll('.table-row');
            let visible  = 0;

            rows.forEach(row => {
                const nameMatch   = row.dataset.name.includes(term);
                const isbnMatch   = row.dataset.isbn.includes(term);
                const statusMatch = status === 'all' || row.dataset.status === status;
                const show        = (nameMatch || isbnMatch) && statusMatch;

                row.style.display = show ? '' : 'none';
                if(show) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
    </script>

</body>
</html>
<?php } ?>