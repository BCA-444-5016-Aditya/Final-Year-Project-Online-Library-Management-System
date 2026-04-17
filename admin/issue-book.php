<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

if(isset($_POST['issue']))
{
$studentid = strtoupper($_POST['studentid']);
$bookid    = $_POST['bookid'];
$aremark   = $_POST['aremark'];
$aqty      = $_POST['aqty'];

if($aqty > 0) {
    $sql = "INSERT INTO tblissuedbookdetails(StudentID,BookId,remark)
            VALUES(:studentid,:bookid,:aremark)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':studentid', $studentid, PDO::PARAM_STR);
    $query->bindParam(':bookid',    $bookid,    PDO::PARAM_STR);
    $query->bindParam(':aremark',   $aremark,   PDO::PARAM_STR);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    if($lastInsertId) {
        $_SESSION['msg'] = "Book issued successfully to student $studentid.";
        header('location:manage-issued-books.php');
    } else {
        $_SESSION['error'] = "Something went wrong. Please try again.";
        header('location:manage-issued-books.php');
    }
} else {
    $_SESSION['error'] = "Book is not available. All copies are currently issued.";
    header('location:manage-issued-books.php');
}
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Issue Book" />
    <title>LibraryHub | Issue New Book</title>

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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Fetch student details on blur
        function getstudent() {
            const val = $("#studentid").val().trim();
            if(!val) return;
            $("#studentLoader").show();
            $("#get_student_name").html('');
            $.ajax({
                url:  "get_student.php",
                data: 'studentid=' + val,
                type: "POST",
                success: function(data) {
                    $("#get_student_name").html(data);
                    $("#studentLoader").hide();
                },
                error: function() { $("#studentLoader").hide(); }
            });
        }

        // Fetch book details on blur
        function getbook() {
            const val = $("#bookid").val().trim();
            if(!val) return;
            $("#bookLoader").show();
            $("#get_book_name").html('');
            $.ajax({
                url:  "get_book.php",
                data: 'bookid=' + val,
                type: "POST",
                success: function(data) {
                    $("#get_book_name").html(data);
                    $("#bookLoader").hide();
                },
                error: function() { $("#bookLoader").hide(); }
            });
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
                    <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-exchange mr-2"></i> Book Circulation
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Issue New Book</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Assign a book to a registered student by entering their ID and the book details.
                    </p>
                </div>
                <a href="manage-issued-books.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Records
                </a>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left: Info Panel -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Icon Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 text-white p-7 shadow-xl">
                        <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-white/15 mb-5">
                            <i class="fa fa-exchange" style="font-size:1.4rem;"></i>
                        </div>
                        <h3 class="font-serif text-lg font-bold mb-2">Issue a Book</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">
                            Enter a valid Student ID and a Book ISBN or title. The system will verify both before allowing the issue.
                        </p>
                    </div>

                    <!-- Steps Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-5">
                            How It Works
                        </h4>
                        <ol class="space-y-4">
                            <li class="flex items-start gap-3">
                                <span class="flex-shrink-0 h-7 w-7 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                                <div>
                                    <p class="text-sm font-medium text-slate-700">Enter Student ID</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Student details will auto-load on blur</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex-shrink-0 h-7 w-7 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                                <div>
                                    <p class="text-sm font-medium text-slate-700">Enter ISBN or Book Title</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Book details and availability will load</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex-shrink-0 h-7 w-7 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">3</span>
                                <div>
                                    <p class="text-sm font-medium text-slate-700">Add a Remark</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Note any condition or special info</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex-shrink-0 h-7 w-7 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">4</span>
                                <div>
                                    <p class="text-sm font-medium text-slate-700">Confirm Issue</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Click Issue Book to finalize</p>
                                </div>
                            </li>
                        </ol>

                        <!-- Quick Links -->
                        <div class="mt-5 pt-5 border-t border-slate-100 space-y-2">
                            <a href="manage-issued-books.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-blue-50 transition group">
                                <i class="fa fa-list" style="color:#2563eb; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-blue-700">Issued Books</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                            <a href="reg-students.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-indigo-50 transition group">
                                <i class="fa fa-users" style="color:#4f46e5; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-indigo-700">All Students</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                            <a href="manage-books.php" style="text-decoration:none;"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-slate-50 transition group">
                                <i class="fa fa-book" style="color:#64748b; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">All Books</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right: Issue Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-plus-circle" style="color:#2563eb;"></i>
                                Issue Book Form
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Fields marked <span class="text-red-500 font-bold">*</span> are required.
                            </p>
                        </div>

                        <form role="form" method="post" class="space-y-6">

                            <!-- ── STEP 1: Student ── -->
                            <div class="rounded-2xl bg-indigo-50 border border-indigo-100 p-5 space-y-4">
                                <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wide">
                                    <i class="fa fa-user-circle mr-1"></i> Step 1 — Student Details
                                </p>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="fa fa-id-card-o mr-2" style="color:#4f46e5;"></i>
                                        Student ID <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-10 text-sm outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition uppercase"
                                            type="text"
                                            name="studentid"
                                            id="studentid"
                                            placeholder="Enter student ID (e.g. STU001)"
                                            onblur="getstudent()"
                                            autocomplete="off"
                                            required
                                        />
                                        <span id="studentLoader" style="display:none;"
                                              class="absolute right-3 top-1/2 -translate-y-1/2">
                                            <i class="fa fa-spinner fa-spin" style="color:#4f46e5;"></i>
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-1.5">
                                        <i class="fa fa-info-circle mr-1"></i>
                                        Student details will auto-load when you leave the field.
                                    </p>
                                </div>

                                <!-- Student Result -->
                                <div id="get_student_name" class="empty:hidden"></div>
                            </div>

                            <!-- ── STEP 2: Book ── -->
                            <div class="rounded-2xl bg-blue-50 border border-blue-100 p-5 space-y-4">
                                <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">
                                    <i class="fa fa-book mr-1"></i> Step 2 — Book Details
                                </p>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="fa fa-barcode mr-2" style="color:#2563eb;"></i>
                                        ISBN Number or Book Title <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-10 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                            type="text"
                                            name="bookid"
                                            id="bookid"
                                            placeholder="Enter ISBN or book title"
                                            onblur="getbook()"
                                            autocomplete="off"
                                            required
                                        />
                                        <span id="bookLoader" style="display:none;"
                                              class="absolute right-3 top-1/2 -translate-y-1/2">
                                            <i class="fa fa-spinner fa-spin" style="color:#2563eb;"></i>
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-1.5">
                                        <i class="fa fa-info-circle mr-1"></i>
                                        Book availability will auto-check when you leave the field.
                                    </p>
                                </div>

                                <!-- Hidden qty field populated by get_book.php response -->
                                <input type="hidden" name="aqty" id="aqty" value="0" />

                                <!-- Book Result -->
                                <div id="get_book_name" class="empty:hidden"></div>
                            </div>

                            <!-- ── STEP 3: Remark ── -->
                            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-4">
                                <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                    <i class="fa fa-pencil mr-1"></i> Step 3 — Remark
                                </p>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="fa fa-comment mr-2" style="color:#64748b;"></i>
                                        Remark <span class="text-red-500">*</span>
                                    </label>
                                    <textarea
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-slate-200 focus:border-slate-400 transition resize-none"
                                        name="aremark"
                                        id="aremark"
                                        rows="3"
                                        placeholder="e.g. Book condition: Good. Issued for semester project..."
                                        required
                                    ></textarea>
                                    <p class="text-xs text-slate-400 mt-1.5">
                                        <i class="fa fa-info-circle mr-1"></i>
                                        Note the book's condition or any relevant information.
                                    </p>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                                <button
                                    type="submit"
                                    name="issue"
                                    id="submit"
                                    class="flex-1 rounded-xl bg-slate-800 text-white py-3 font-semibold text-sm shadow-lg shadow-slate-800/20 hover:bg-slate-900 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-exchange"></i> Issue Book
                                </button>
                                <a href="manage-issued-books.php" style="text-decoration:none;"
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