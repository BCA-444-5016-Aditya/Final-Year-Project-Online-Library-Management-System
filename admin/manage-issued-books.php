<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

// --- Summary Queries ---
// Total issued
$sqlTotal = "SELECT id FROM tblissuedbookdetails";
$qTotal   = $dbh->prepare($sqlTotal);
$qTotal->execute();
$totalIssued = $qTotal->rowCount();

// Pending returns
$sqlPending = "SELECT id FROM tblissuedbookdetails WHERE (RetrunStatus='' OR RetrunStatus IS NULL)";
$qPending   = $dbh->prepare($sqlPending);
$qPending->execute();
$pendingCount = $qPending->rowCount();

// Returned
$returnedCount = $totalIssued - $pendingCount;

// Main records
$sql = "SELECT tblstudents.FullName, tblstudents.StudentId,
               tblbooks.BookName, tblbooks.ISBNNumber,
               tblissuedbookdetails.IssuesDate, tblissuedbookdetails.ReturnDate,
               tblissuedbookdetails.fine, tblissuedbookdetails.RetrunStatus,
               tblissuedbookdetails.id AS rid
        FROM tblissuedbookdetails
        JOIN tblstudents ON tblstudents.StudentId = tblissuedbookdetails.StudentId
        JOIN tblbooks    ON tblbooks.id            = tblissuedbookdetails.BookId
        ORDER BY tblissuedbookdetails.id DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results    = $query->fetchAll(PDO::FETCH_OBJ);
$totalRows  = $query->rowCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Manage Issued Books" />
    <title>LibraryHub | Manage Issued Books</title>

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
                    <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-exchange mr-2"></i> Circulation Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Manage Issued Books</h1>
                    <p class="mt-1 text-slate-500 text-sm">Track all book issues, returns, and overdue records.</p>
                </div>
                <a href="dashboard.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            <!-- Session Flash Messages -->
            <?php if(!empty($_SESSION['error'])): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-red-50 border border-red-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <i class="fa fa-times-circle" style="color:#e11d48;"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-700 text-sm">Error</p>
                    <p class="text-red-600 text-sm mt-0.5"><?php echo htmlentities($_SESSION['error']); ?></p>
                </div>
            </div>
            <?php $_SESSION['error'] = ''; endif; ?>

            <?php if(!empty($_SESSION['msg'])): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-green-50 border border-green-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                    <i class="fa fa-check-circle" style="color:#16a34a;"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-700 text-sm">Success</p>
                    <p class="text-green-600 text-sm mt-0.5"><?php echo htmlentities($_SESSION['msg']); ?></p>
                </div>
            </div>
            <?php $_SESSION['msg'] = ''; endif; ?>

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
            <?php $_SESSION['delmsg'] = ''; endif; ?>

            <!-- Summary Cards -->
            <div class="grid grid-cols-3 gap-5 mb-8">

                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-exchange" style="color:#2563eb; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalIssued; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Total Issued</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border <?php echo $pendingCount > 0 ? 'border-amber-200' : 'border-slate-200'; ?> shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-clock-o" style="color:#f59e0b; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold <?php echo $pendingCount > 0 ? 'text-amber-500' : 'text-slate-900'; ?>">
                            <?php echo $pendingCount; ?>
                        </p>
                        <p class="text-xs text-slate-400 mt-0.5">Pending Returns</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-green-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-check-circle" style="color:#16a34a; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $returnedCount; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Returned</p>
                    </div>
                </div>

            </div>

            <!-- Search + Filter Bar -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <div class="relative flex-1 max-w-sm">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        id="recordSearch"
                        placeholder="Search by student, book, or ISBN..."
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

                <!-- Table Header Bar -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i class="fa fa-list" style="color:#2563eb;"></i> Issued Book Records
                    </h2>
                    <span class="text-xs text-slate-400">
                        <?php echo $totalRows; ?> record<?php echo $totalRows != 1 ? 's' : ''; ?>
                    </span>
                </div>

                <?php if($totalRows > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="issuedTable">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-left">
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">#</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Student</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Book</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">ISBN</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Issue Date</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Return Date</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php $cnt = 1; foreach($results as $result):
                                $isReturned = !empty($result->ReturnDate);
                                $hasFine    = !empty($result->fine) && (float)$result->fine > 0;
                            ?>
                            <tr class="issue-row hover:bg-slate-50 transition"
                                data-status="<?php echo $isReturned ? 'returned' : 'pending'; ?>"
                                data-student="<?php echo strtolower(htmlentities($result->FullName)); ?>"
                                data-book="<?php echo strtolower(htmlentities($result->BookName)); ?>"
                                data-isbn="<?php echo strtolower(htmlentities($result->ISBNNumber)); ?>">

                                <!-- # -->
                                <td class="px-5 py-4 text-slate-400 font-medium"><?php echo $cnt; ?></td>

                                <!-- Student -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                                            <i class="fa fa-user" style="color:#4f46e5; font-size:0.8rem;"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800 text-sm">
                                                <?php echo htmlentities($result->FullName); ?>
                                            </p>
                                            <p class="text-xs text-slate-400 font-mono">
                                                ID: <?php echo htmlentities($result->StudentId); ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Book -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                            <i class="fa fa-book" style="color:#2563eb; font-size:0.8rem;"></i>
                                        </div>
                                        <p class="font-medium text-slate-700 text-sm max-w-[160px] leading-snug">
                                            <?php echo htmlentities($result->BookName); ?>
                                        </p>
                                    </div>
                                </td>

                                <!-- ISBN -->
                                <td class="px-5 py-4 font-mono text-xs text-slate-500">
                                    <?php echo htmlentities($result->ISBNNumber); ?>
                                </td>

                                <!-- Issue Date -->
                                <td class="px-5 py-4 text-slate-600 text-sm">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa fa-calendar" style="color:#94a3b8; font-size:0.7rem;"></i>
                                        <?php echo htmlentities($result->IssuesDate); ?>
                                    </div>
                                </td>

                                <!-- Return Date -->
                                <td class="px-5 py-4">
                                    <?php if($isReturned): ?>
                                        <div class="flex items-center gap-1.5 text-slate-600 text-sm">
                                            <i class="fa fa-calendar-check-o" style="color:#16a34a; font-size:0.7rem;"></i>
                                            <?php echo htmlentities($result->ReturnDate); ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Not Returned
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td class="px-5 py-4">
                                    <?php if($isReturned): ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Returned
                                        </span>
                                    <?php else: ?>
                                        <div class="space-y-1">
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-1">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Pending
                                            </span>
                                            <?php if($hasFine): ?>
                                            <br>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 text-red-600 text-xs font-semibold px-3 py-1 mt-1">
                                                <i class="fa fa-exclamation-circle" style="font-size:0.65rem;"></i>
                                                Fine: $<?php echo number_format((float)$result->fine, 2); ?>
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Action -->
                                <td class="px-5 py-4">
                                    <a href="update-issue-bookdeails.php?rid=<?php echo htmlentities($result->rid); ?>"
                                       style="text-decoration:none;"
                                       class="inline-flex items-center gap-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-2 text-xs font-semibold transition">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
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
                    <p class="font-semibold text-slate-600">No matching records</p>
                    <p class="text-slate-400 text-sm mt-1">Try a different search or filter.</p>
                </div>

                <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-24 px-6">
                    <div class="inline-flex items-center justify-center h-24 w-24 rounded-3xl bg-amber-50 mb-6 mx-auto">
                        <i class="fa fa-exchange" style="font-size:2.5rem; color:#f59e0b;"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-slate-700">No Books Issued Yet</h3>
                    <p class="text-slate-400 mt-2 text-sm max-w-xs mx-auto">
                        No books have been issued to any student. Records will appear here once books are issued.
                    </p>
                    <a href="dashboard.php" style="text-decoration:none;"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-slate-800 text-white px-6 py-3 font-semibold text-sm hover:bg-slate-900 transition shadow-lg">
                        <i class="fa fa-home"></i> Back to Dashboard
                    </a>
                </div>
                <?php endif; ?>

            </div>

            <!-- Back Link -->
            <div class="mt-6 text-center">
                <a href="dashboard.php" style="text-decoration:none;"
                   class="inline-flex items-center text-sm text-slate-500 hover:text-slate-800 transition font-medium">
                    <i class="fa fa-arrow-left mr-2"></i> Back to Dashboard
                </a>
            </div>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script src="../assets/js/jquery-1.10.2.js"></script>
    <script src="../assets/js/bootstrap.js"></script>
    <script src="../assets/js/custom.js"></script>

    <script>
        function filterRows() {
            const term   = document.getElementById('recordSearch').value.toLowerCase();
            const status = document.getElementById('statusFilter').value;
            const rows   = document.querySelectorAll('.issue-row');
            let visible  = 0;

            rows.forEach(row => {
                const studentMatch = row.dataset.student.includes(term);
                const bookMatch    = row.dataset.book.includes(term);
                const isbnMatch    = row.dataset.isbn.includes(term);
                const statusMatch  = status === 'all' || row.dataset.status === status;
                const show = (studentMatch || bookMatch || isbnMatch) && statusMatch;

                row.style.display = show ? '' : 'none';
                if(show) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
    </script>

</body>
</html>
<?php } ?>