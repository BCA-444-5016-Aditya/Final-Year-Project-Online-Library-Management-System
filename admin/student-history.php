<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

// Validate student ID
if(empty($_GET['stdid'])) {
    header('location:reg-students.php');
    exit();
}
$sid = $_GET['stdid'];

// Fetch student profile
$sqlStd = "SELECT * FROM tblstudents WHERE StudentId=:sid";
$qStd   = $dbh->prepare($sqlStd);
$qStd->bindParam(':sid', $sid, PDO::PARAM_STR);
$qStd->execute();
$student = $qStd->fetch(PDO::FETCH_OBJ);

if(!$student) {
    header('location:reg-students.php');
    exit();
}

// Fetch borrowing history
$sql = "SELECT tblstudents.StudentId, tblstudents.FullName, tblstudents.EmailId,
               tblstudents.MobileNumber, tblbooks.BookName, tblbooks.ISBNNumber,
               tblbooks.bookImage, tblbooks.id AS bid,
               tblissuedbookdetails.IssuesDate, tblissuedbookdetails.ReturnDate,
               tblissuedbookdetails.id AS rid, tblissuedbookdetails.fine,
               tblissuedbookdetails.RetrunStatus
        FROM tblissuedbookdetails
        JOIN tblstudents ON tblstudents.StudentId = tblissuedbookdetails.StudentId
        JOIN tblbooks    ON tblbooks.id            = tblissuedbookdetails.BookId
        WHERE tblstudents.StudentId = :sid
        ORDER BY tblissuedbookdetails.id DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':sid', $sid, PDO::PARAM_STR);
$query->execute();
$results    = $query->fetchAll(PDO::FETCH_OBJ);
$totalIssued = $query->rowCount();

// Summary counts
$returned   = 0;
$pending    = 0;
$totalFine  = 0;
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
    <meta name="description" content="LibraryHub - Student History" />
    <title>LibraryHub | Student History</title>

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
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-indigo-200/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-slate-200/30 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-indigo-100 text-indigo-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-history mr-2"></i> Student Records
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Borrowing History</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Complete book issue and return history for Student ID
                        <span class="font-mono font-semibold text-slate-700"><?php echo htmlentities($sid); ?></span>
                    </p>
                </div>
                <a href="reg-students.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Students
                </a>
            </div>

            <!-- Student Profile Card -->
            <div class="rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 text-white px-8 py-8 shadow-2xl mb-8 flex flex-col sm:flex-row sm:items-center gap-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-white/15 shrink-0">
                    <i class="fa fa-user" style="font-size:2.2rem; color:rgba(255,255,255,0.85);"></i>
                </div>
                <div class="flex-1">
                    <h2 class="font-serif text-2xl font-bold">
                        <?php echo htmlentities($student->FullName); ?>
                    </h2>
                    <div class="flex flex-wrap gap-4 mt-2">
                        <span class="text-slate-300 text-sm flex items-center gap-1.5">
                            <i class="fa fa-envelope" style="font-size:0.75rem;"></i>
                            <?php echo htmlentities($student->EmailId); ?>
                        </span>
                        <span class="text-slate-300 text-sm flex items-center gap-1.5">
                            <i class="fa fa-phone" style="font-size:0.75rem;"></i>
                            <?php echo htmlentities($student->MobileNumber); ?>
                        </span>
                        <span class="text-slate-300 text-sm flex items-center gap-1.5">
                            <i class="fa fa-id-card-o" style="font-size:0.75rem;"></i>
                            ID: <?php echo htmlentities($student->StudentId); ?>
                        </span>
                        <span class="text-slate-300 text-sm flex items-center gap-1.5">
                            <i class="fa fa-calendar" style="font-size:0.75rem;"></i>
                            Joined: <?php echo htmlentities($student->RegDate); ?>
                        </span>
                    </div>
                </div>
                <!-- Account Status -->
                <div class="shrink-0">
                    <?php if($student->Status == 1): ?>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-400/20 text-green-300 text-xs font-semibold px-4 py-2">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-400 animate-pulse"></span>
                            Active Account
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-400/20 text-red-300 text-xs font-semibold px-4 py-2">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                            Blocked Account
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-book" style="color:#2563eb; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalIssued; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Total Issued</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-green-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-check-circle" style="color:#16a34a; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $returned; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Returned</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border <?php echo $pending > 0 ? 'border-amber-200' : 'border-slate-200'; ?> shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-clock-o" style="color:#f59e0b; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold <?php echo $pending > 0 ? 'text-amber-500' : 'text-slate-900'; ?>">
                            <?php echo $pending; ?>
                        </p>
                        <p class="text-xs text-slate-400 mt-0.5">Pending Returns</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border <?php echo $totalFine > 0 ? 'border-red-200' : 'border-slate-200'; ?> shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-usd" style="color:#e11d48; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold <?php echo $totalFine > 0 ? 'text-red-500' : 'text-slate-900'; ?>">
                            $<?php echo number_format($totalFine, 2); ?>
                        </p>
                        <p class="text-xs text-slate-400 mt-0.5">Total Fines</p>
                    </div>
                </div>

            </div>

            <!-- Search Bar -->
            <div class="mb-6 flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-sm">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        id="historySearch"
                        placeholder="Search by book name or ISBN..."
                        onkeyup="filterRows()"
                        class="w-full rounded-xl border border-slate-300 bg-white pl-11 pr-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm"
                    />
                </div>
                <select id="statusFilter" onchange="filterRows()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm">
                    <option value="all">All Records</option>
                    <option value="pending">Pending Return</option>
                    <option value="returned">Returned</option>
                </select>
            </div>

            <!-- History Table Card -->
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">

                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i class="fa fa-history" style="color:#4f46e5;"></i>
                        Issue Records for <?php echo htmlentities($student->FullName); ?>
                    </h2>
                    <span class="text-xs text-slate-400">
                        <?php echo $totalIssued; ?> record<?php echo $totalIssued != 1 ? 's' : ''; ?>
                    </span>
                </div>

                <?php if($totalIssued > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-left">
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">#</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Book</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">ISBN</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Issue Date</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Return Date</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Fine</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php $cnt = 1; foreach($results as $result):
                                $isReturned = !empty($result->ReturnDate);
                                $hasFine    = !empty($result->fine) && (float)$result->fine > 0;
                            ?>
                            <tr class="history-row hover:bg-slate-50 transition"
                                data-status="<?php echo $isReturned ? 'returned' : 'pending'; ?>"
                                data-book="<?php echo strtolower(htmlentities($result->BookName)); ?>"
                                data-isbn="<?php echo strtolower(htmlentities($result->ISBNNumber)); ?>">

                                <!-- # -->
                                <td class="px-5 py-4 text-slate-400 font-medium"><?php echo $cnt; ?></td>

                                <!-- Book -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <!-- Book thumbnail -->
                                        <div class="h-12 w-9 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                            <?php if(!empty($result->bookImage) && file_exists("bookimg/" . $result->bookImage)): ?>
                                                <img src="bookimg/<?php echo htmlentities($result->bookImage); ?>"
                                                     alt="cover"
                                                     class="h-full w-full object-cover" />
                                            <?php else: ?>
                                                <i class="fa fa-book" style="color:#cbd5e1; font-size:0.85rem;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <p class="font-semibold text-slate-800 text-sm max-w-[160px] leading-snug">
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

                                <!-- Fine -->
                                <td class="px-5 py-4">
                                    <?php if($isReturned): ?>
                                        <?php if($hasFine): ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 text-red-600 text-xs font-semibold px-3 py-1">
                                                <i class="fa fa-exclamation-circle" style="font-size:0.65rem;"></i>
                                                $<?php echo number_format((float)$result->fine, 2); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-green-100 text-green-600 text-xs font-semibold px-3 py-1">
                                                <i class="fa fa-check" style="font-size:0.65rem;"></i>
                                                No Fine
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400">—</span>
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
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Pending
                                        </span>
                                    <?php endif; ?>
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
                <div class="text-center py-20 px-6">
                    <div class="inline-flex items-center justify-center h-20 w-20 rounded-3xl bg-indigo-50 mb-5 mx-auto">
                        <i class="fa fa-book" style="font-size:2rem; color:#4f46e5;"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-slate-700">No Borrowing History</h3>
                    <p class="text-slate-400 text-sm mt-2 max-w-xs mx-auto">
                        <?php echo htmlentities($student->FullName); ?> has not borrowed any books yet.
                    </p>
                    <a href="reg-students.php" style="text-decoration:none;"
                       class="mt-5 inline-flex items-center gap-2 rounded-xl bg-slate-800 text-white px-5 py-3 font-semibold text-sm hover:bg-slate-900 transition shadow-lg">
                        <i class="fa fa-arrow-left"></i> Back to Students
                    </a>
                </div>
                <?php endif; ?>

            </div>

            <!-- Action Footer -->
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="reg-students.php" style="text-decoration:none;"
                   class="inline-flex items-center text-sm text-slate-500 hover:text-slate-800 transition font-medium">
                    <i class="fa fa-arrow-left mr-2"></i> Back to All Students
                </a>
                <?php if($student->Status == 1): ?>
                <a href="reg-students.php?inid=<?php echo htmlentities($student->id); ?>"
                   style="text-decoration:none;"
                   onclick="return confirm('Block <?php echo htmlentities($student->FullName); ?>?')"
                   class="inline-flex items-center gap-2 rounded-xl bg-red-50 border border-red-200 text-red-600 px-5 py-2.5 font-semibold text-sm hover:bg-red-100 transition">
                    <i class="fa fa-ban"></i> Block This Student
                </a>
                <?php else: ?>
                <a href="reg-students.php?id=<?php echo htmlentities($student->id); ?>"
                   style="text-decoration:none;"
                   onclick="return confirm('Activate <?php echo htmlentities($student->FullName); ?>?')"
                   class="inline-flex items-center gap-2 rounded-xl bg-green-50 border border-green-200 text-green-700 px-5 py-2.5 font-semibold text-sm hover:bg-green-100 transition">
                    <i class="fa fa-check-circle"></i> Activate This Student
                </a>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script>
        function filterRows() {
            const term   = document.getElementById('historySearch').value.toLowerCase();
            const status = document.getElementById('statusFilter').value;
            const rows   = document.querySelectorAll('.history-row');
            let visible  = 0;

            rows.forEach(row => {
                const bookMatch  = row.dataset.book.includes(term);
                const isbnMatch  = row.dataset.isbn.includes(term);
                const statMatch  = status === 'all' || row.dataset.status === status;
                const show = (bookMatch || isbnMatch) && statMatch;
                row.style.display = show ? '' : 'none';
                if(show) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
    </script>

</body>
</html>
<?php } ?>