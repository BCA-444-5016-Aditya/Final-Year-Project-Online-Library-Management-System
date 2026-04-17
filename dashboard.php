<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
  { 
header('location:index.php');
}
else{

    // --- Data Queries ---
    $sid = $_SESSION['stdid'];

    // Total books listed
    $sql = "SELECT id FROM tblbooks";
    $query = $dbh->prepare($sql);
    $query->execute();
    $listdbooks = $query->rowCount();

    // Books not returned yet
    $rsts = 0;
    $sql2 = "SELECT id FROM tblissuedbookdetails WHERE StudentID=:sid AND (RetrunStatus=:rsts OR RetrunStatus IS NULL OR RetrunStatus='')";
    $query2 = $dbh->prepare($sql2);
    $query2->bindParam(':sid', $sid, PDO::PARAM_STR);
    $query2->bindParam(':rsts', $rsts, PDO::PARAM_STR);
    $query2->execute();
    $returnedbooks = $query2->rowCount();

    // Total issued books
    $ret = $dbh->prepare("SELECT id FROM tblissuedbookdetails WHERE StudentID=:sid");
    $ret->bindParam(':sid', $sid, PDO::PARAM_STR);
    $ret->execute();
    $totalissuedbook = $ret->rowCount();

    // Student name — safe fallback to session email
    $studentName = htmlentities($_SESSION['login']);
    try {
        $nameq = $dbh->prepare("SELECT FullName FROM tblstudents WHERE StudentId=:sid");
        $nameq->bindParam(':sid', $sid, PDO::PARAM_STR);
        $nameq->execute();
        $student = $nameq->fetch(PDO::FETCH_OBJ);
        if($student && !empty($student->FullName)) {
            $studentName = htmlentities($student->FullName);
        }
    } catch(Exception $e) {
        // silently fall back to email
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Student Dashboard" />
    <title>LibraryHub | My Dashboard</title>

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
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <?php include('includes/header.php'); ?>

    <main class="relative min-h-screen py-12">

        <!-- Background Decorations (pointer-events-none so they never block content) -->
        <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute top-0 left-0 h-72 w-72 rounded-full bg-blue-200/30 blur-3xl"></div>
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-indigo-200/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Banner -->
            <div class="rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white px-8 py-10 shadow-2xl mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div>
                    <p class="text-blue-200 text-sm font-medium mb-1">
                        <i class="fa fa-sun-o mr-1"></i> Welcome back,
                    </p>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold">
                        <?php echo $studentName; ?>
                    </h1>
                    <p class="mt-2 text-blue-100 text-sm">
                        Here's a snapshot of your library activity.
                    </p>
                </div>
                <div class="inline-flex items-center justify-center h-20 w-20 rounded-2xl bg-white/20 shrink-0">
                    <i class="fa fa-user" style="font-size: 3.5rem; color: rgba(255,255,255,0.85);"></i>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">

                <!-- Books Listed -->
                <a href="listed-books.php" class="group rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-7 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-16 w-16 rounded-2xl bg-blue-50 group-hover:bg-blue-100 transition flex items-center justify-center">
                        <i class="fa fa-book" style="font-size: 1.75rem; color: #2563eb;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($listdbooks); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Books Listed</p>
                        <p class="text-xs text-blue-500 font-medium mt-1">
                            Browse catalog <i class="fa fa-arrow-right ml-1"></i>
                        </p>
                    </div>
                </a>

                <!-- Pending Returns -->
                <div class="rounded-3xl bg-white border <?php echo $returnedbooks > 0 ? 'border-amber-300' : 'border-slate-200'; ?> shadow-sm p-7 flex items-center gap-5">
                    <div class="flex-shrink-0 h-16 w-16 rounded-2xl bg-amber-50 flex items-center justify-center">
                        <i class="fa fa-clock-o" style="font-size: 1.75rem; color: #f59e0b;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($returnedbooks); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Pending Returns</p>
                        <?php if($returnedbooks > 0): ?>
                        <p class="text-xs text-amber-500 font-medium mt-1">
                            <i class="fa fa-exclamation-circle mr-1"></i> Please return on time
                        </p>
                        <?php else: ?>
                        <p class="text-xs text-green-500 font-medium mt-1">
                            <i class="fa fa-check-circle mr-1"></i> All clear!
                        </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Total Issued Books -->
                <a href="issued-books.php" class="group rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-7 flex items-center gap-5 no-underline">
                    <div class="flex-shrink-0 h-16 w-16 rounded-2xl bg-green-50 group-hover:bg-green-100 transition flex items-center justify-center">
                        <i class="fa fa-check-square-o" style="font-size: 1.75rem; color: #16a34a;"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-900"><?php echo htmlentities($totalissuedbook); ?></p>
                        <p class="text-sm text-slate-500 mt-0.5">Total Issued Books</p>
                        <p class="text-xs text-green-500 font-medium mt-1">
                            View history <i class="fa fa-arrow-right ml-1"></i>
                        </p>
                    </div>
                </a>

            </div>

            <!-- Quick Actions -->
            <div>
                <h2 class="font-serif text-2xl font-bold text-slate-900 mb-5">Quick Actions</h2>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

                    <a href="listed-books.php"
                        class="group flex items-center gap-4 rounded-2xl bg-white border border-slate-200 px-5 py-4 shadow-sm hover:shadow-md hover:border-blue-300 transition no-underline">
                        <div class="h-11 w-11 rounded-xl bg-blue-50 group-hover:bg-blue-100 transition flex items-center justify-center shrink-0">
                            <i class="fa fa-search" style="color: #2563eb;"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">Browse Books</p>
                            <p class="text-xs text-slate-400">Explore the catalog</p>
                        </div>
                    </a>

                    <a href="issued-books.php"
                        class="group flex items-center gap-4 rounded-2xl bg-white border border-slate-200 px-5 py-4 shadow-sm hover:shadow-md hover:border-green-300 transition no-underline">
                        <div class="h-11 w-11 rounded-xl bg-green-50 group-hover:bg-green-100 transition flex items-center justify-center shrink-0">
                            <i class="fa fa-list-alt" style="color: #16a34a;"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">Issued Books</p>
                            <p class="text-xs text-slate-400">Borrowing history</p>
                        </div>
                    </a>

                    <a href="my-profile.php"
                        class="group flex items-center gap-4 rounded-2xl bg-white border border-slate-200 px-5 py-4 shadow-sm hover:shadow-md hover:border-indigo-300 transition no-underline">
                        <div class="h-11 w-11 rounded-xl bg-indigo-50 group-hover:bg-indigo-100 transition flex items-center justify-center shrink-0">
                            <i class="fa fa-user" style="color: #4f46e5;"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">My Profile</p>
                            <p class="text-xs text-slate-400">Update your details</p>
                        </div>
                    </a>

                    <a href="user-forgot-password.php"
                        class="group flex items-center gap-4 rounded-2xl bg-white border border-slate-200 px-5 py-4 shadow-sm hover:shadow-md hover:border-rose-300 transition no-underline">
                        <div class="h-11 w-11 rounded-xl bg-rose-50 group-hover:bg-rose-100 transition flex items-center justify-center shrink-0">
                            <i class="fa fa-key" style="color: #e11d48;"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">Change Password</p>
                            <p class="text-xs text-slate-400">Keep account secure</p>
                        </div>
                    </a>

                </div>
            </div>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>
<?php } ?>