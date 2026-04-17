<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_POST['return']))
{
$rid    = intval($_GET['rid']);
$fine   = $_POST['fine'];
$rstatus = 1;
$bookid = $_POST['bookid'];

$sql = "UPDATE tblissuedbookdetails SET fine=:fine, RetrunStatus=:rstatus WHERE id=:rid";
$query = $dbh->prepare($sql);
$query->bindParam(':rid',     $rid,     PDO::PARAM_STR);
$query->bindParam(':fine',    $fine,    PDO::PARAM_STR);
$query->bindParam(':rstatus', $rstatus, PDO::PARAM_STR);
$query->execute();

$sql2 = "UPDATE tblbooks SET isIssued=0 WHERE id=:bookid";
$query2 = $dbh->prepare($sql2);
$query2->bindParam(':bookid', $bookid, PDO::PARAM_STR);
$query2->execute();

$_SESSION['msg'] = "Book returned successfully.";
header('location:manage-issued-books.php');
exit();
}

// Fetch issue record
$rid = intval($_GET['rid']);
$sql = "SELECT tblstudents.StudentId, tblstudents.FullName, tblstudents.EmailId,
               tblstudents.MobileNumber, tblbooks.BookName, tblbooks.ISBNNumber,
               tblissuedbookdetails.IssuesDate, tblissuedbookdetails.ReturnDate,
               tblissuedbookdetails.id AS rid, tblissuedbookdetails.fine,
               tblissuedbookdetails.RetrunStatus, tblbooks.id AS bid,
               tblbooks.bookImage
        FROM tblissuedbookdetails
        JOIN tblstudents ON tblstudents.StudentId = tblissuedbookdetails.StudentId
        JOIN tblbooks    ON tblbooks.id            = tblissuedbookdetails.BookId
        WHERE tblissuedbookdetails.id = :rid";
$query = $dbh->prepare($sql);
$query->bindParam(':rid', $rid, PDO::PARAM_STR);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);

if(!$result) {
    header('location:manage-issued-books.php');
    exit();
}

$isReturned = !empty($result->ReturnDate);
$hasFine    = !empty($result->fine) && (float)$result->fine > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Issued Book Details" />
    <title>LibraryHub | Issued Book Details</title>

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

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full <?php echo $isReturned ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'; ?> px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-<?php echo $isReturned ? 'check-circle' : 'clock-o'; ?> mr-2"></i>
                        <?php echo $isReturned ? 'Returned' : 'Pending Return'; ?>
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Issued Book Details</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Record #<?php echo htmlentities($result->rid); ?> —
                        <span class="font-medium text-slate-700"><?php echo htmlentities($result->BookName); ?></span>
                    </p>
                </div>
                <a href="manage-issued-books.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Records
                </a>
            </div>

            <form role="form" method="post">
                <input type="hidden" name="bookid" value="<?php echo htmlentities($result->bid); ?>" />

                <div class="grid lg:grid-cols-3 gap-6">

                    <!-- Left: Book Cover + Status -->
                    <div class="lg:col-span-1 space-y-5">

                        <!-- Book Cover -->
                        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                            <h3 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                                <i class="fa fa-book mr-2" style="color:#2563eb;"></i> Book Cover
                            </h3>
                            <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 mb-3"
                                 style="height:200px;">
                                <?php if(!empty($result->bookImage) && file_exists("bookimg/" . $result->bookImage)): ?>
                                    <img src="bookimg/<?php echo htmlentities($result->bookImage); ?>"
                                         alt="<?php echo htmlentities($result->BookName); ?>"
                                         class="h-full w-full object-cover" />
                                <?php else: ?>
                                    <div class="h-full flex flex-col items-center justify-center gap-2 text-slate-300">
                                        <i class="fa fa-book" style="font-size:3rem;"></i>
                                        <p class="text-xs">No image</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="font-serif font-bold text-slate-800 text-center text-sm leading-snug">
                                <?php echo htmlentities($result->BookName); ?>
                            </p>
                            <p class="text-xs text-slate-400 text-center font-mono mt-1">
                                <?php echo htmlentities($result->ISBNNumber); ?>
                            </p>
                        </div>

                        <!-- Return Status Card -->
                        <div class="rounded-3xl <?php echo $isReturned ? 'bg-gradient-to-br from-green-500 to-emerald-600' : 'bg-gradient-to-br from-amber-500 to-orange-600'; ?> text-white p-6 shadow-xl">
                            <div class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-white/20 mb-4">
                                <i class="fa fa-<?php echo $isReturned ? 'check-circle' : 'clock-o'; ?>" style="font-size:1.3rem;"></i>
                            </div>
                            <h4 class="font-bold text-base mb-1">
                                <?php echo $isReturned ? 'Book Returned' : 'Pending Return'; ?>
                            </h4>
                            <p class="text-sm opacity-80">
                                <?php if($isReturned): ?>
                                    This book was returned on <?php echo htmlentities($result->ReturnDate); ?>.
                                <?php else: ?>
                                    This book has not been returned yet. Set fine and mark as returned below.
                                <?php endif; ?>
                            </p>
                            <?php if($hasFine): ?>
                            <div class="mt-4 rounded-xl bg-white/20 px-4 py-3">
                                <p class="text-xs opacity-70 mb-0.5">Fine Applied</p>
                                <p class="text-xl font-bold">$<?php echo number_format((float)$result->fine, 2); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- Right: Student + Book Details + Return Form -->
                    <div class="lg:col-span-2 space-y-5">

                        <!-- Student Details -->
                        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-7">
                            <h3 class="font-semibold text-slate-800 flex items-center gap-2 mb-5">
                                <i class="fa fa-user-circle" style="color:#4f46e5;"></i>
                                Student Details
                            </h3>
                            <div class="grid sm:grid-cols-2 gap-5">

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-id-card" style="color:#4f46e5; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">Student ID</p>
                                        <p class="text-sm font-semibold text-slate-800 font-mono">
                                            <?php echo htmlentities($result->StudentId); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                                        <i class="fa fa-user" style="color:#4f46e5; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">Full Name</p>
                                        <p class="text-sm font-semibold text-slate-800">
                                            <?php echo htmlentities($result->FullName); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                                        <i class="fa fa-envelope" style="color:#4f46e5; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">Email Address</p>
                                        <p class="text-sm font-semibold text-slate-800">
                                            <?php echo htmlentities($result->EmailId); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                                        <i class="fa fa-phone" style="color:#4f46e5; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">Mobile Number</p>
                                        <p class="text-sm font-semibold text-slate-800">
                                            <?php echo htmlentities($result->MobileNumber); ?>
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Book Issue Details -->
                        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-7">
                            <h3 class="font-semibold text-slate-800 flex items-center gap-2 mb-5">
                                <i class="fa fa-book" style="color:#2563eb;"></i>
                                Issue Details
                            </h3>
                            <div class="grid sm:grid-cols-2 gap-5">

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                        <i class="fa fa-book" style="color:#2563eb; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">Book Name</p>
                                        <p class="text-sm font-semibold text-slate-800">
                                            <?php echo htmlentities($result->BookName); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                        <i class="fa fa-barcode" style="color:#2563eb; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">ISBN</p>
                                        <p class="text-sm font-semibold text-slate-800 font-mono">
                                            <?php echo htmlentities($result->ISBNNumber); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                                        <i class="fa fa-calendar" style="color:#16a34a; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">Issue Date</p>
                                        <p class="text-sm font-semibold text-slate-800">
                                            <?php echo htmlentities($result->IssuesDate); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl <?php echo $isReturned ? 'bg-green-50' : 'bg-amber-50'; ?> flex items-center justify-center shrink-0">
                                        <i class="fa fa-calendar-check-o" style="color:<?php echo $isReturned ? '#16a34a' : '#f59e0b'; ?>; font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">Return Date</p>
                                        <?php if($isReturned): ?>
                                            <p class="text-sm font-semibold text-green-700">
                                                <?php echo htmlentities($result->ReturnDate); ?>
                                            </p>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Not Returned Yet
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Return Action Card -->
                        <?php if(!$isReturned): ?>
                        <div class="rounded-3xl bg-white border border-amber-200 shadow-sm p-7">
                            <h3 class="font-semibold text-slate-800 flex items-center gap-2 mb-2">
                                <i class="fa fa-undo" style="color:#f59e0b;"></i>
                                Process Book Return
                            </h3>
                            <p class="text-slate-500 text-sm mb-5">
                                Enter any applicable fine and confirm the return to close this record.
                            </p>

                            <!-- Fine Input -->
                            <div class="mb-5">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-inr mr-2" style="color:#2563eb;"></i>
                                    Fine Amount (INR)
                                    <span class="ml-2 text-xs font-normal text-slate-400">Enter 0 if no fine applies</span>
                                </label>
                                <div class="relative max-w-xs">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-semibold">&#8377;</span>
                                    <input
                                        class="w-full rounded-xl border border-slate-300 pl-8 pr-4 py-3 text-sm outline-none focus:ring-4 focus:ring-amber-100 focus:border-amber-400 transition"
                                        type="number"
                                        name="fine"
                                        id="fine"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                        value="0"
                                        required
                                    />
                                </div>
                            </div>

                            <!-- Return Button -->
                            <div class="flex flex-col sm:flex-row gap-3">
                                <button
                                    type="submit"
                                    name="return"
                                    id="submit"
                                    onclick="return confirmReturn()"
                                    class="flex-1 rounded-xl bg-green-600 text-white py-3 font-semibold text-sm shadow-lg shadow-green-600/20 hover:bg-green-700 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-check-circle"></i> Confirm Book Return
                                </button>
                                <a href="manage-issued-books.php" style="text-decoration:none;"
                                   class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition flex items-center justify-center gap-2">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>

                        <?php else: ?>
                        <!-- Already Returned Notice -->
                        <div class="rounded-3xl bg-green-50 border border-green-200 p-6 flex items-start gap-4">
                            <div class="h-12 w-12 rounded-2xl bg-green-100 flex items-center justify-center shrink-0">
                                <i class="fa fa-check-circle" style="color:#16a34a; font-size:1.3rem;"></i>
                            </div>
                            <div>
                                <p class="font-bold text-green-800">This book has been returned</p>
                                <p class="text-green-700 text-sm mt-1">
                                    Returned on <span class="font-semibold"><?php echo htmlentities($result->ReturnDate); ?></span>.
                                    <?php if($hasFine): ?>
                                        A fine of <span class="font-semibold">$<?php echo number_format((float)$result->fine, 2); ?></span> was applied.
                                    <?php else: ?>
                                        No fine was applied.
                                    <?php endif; ?>
                                </p>
                                <a href="manage-issued-books.php" style="text-decoration:none;"
                                   class="inline-flex items-center gap-2 mt-4 rounded-xl bg-green-600 text-white px-5 py-2.5 font-semibold text-sm hover:bg-green-700 transition">
                                    <i class="fa fa-arrow-left"></i> Back to Records
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </form>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script src="../assets/js/jquery-1.10.2.js"></script>
    <script src="../assets/js/bootstrap.js"></script>
    <script src="../assets/js/custom.js"></script>

    <script>
        function confirmReturn() {
            const fine = parseFloat(document.getElementById('fine').value) || 0;
            const msg  = fine > 0
                ? 'Confirm return with a fine of $' + fine.toFixed(2) + '?'
                : 'Confirm return with no fine?';
            return confirm(msg);
        }
    </script>

</body>
</html>
<?php } ?>