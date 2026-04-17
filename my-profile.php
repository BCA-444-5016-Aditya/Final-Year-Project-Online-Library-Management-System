<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['update']))
{    
$sid=$_SESSION['stdid'];  
$fname=$_POST['fullanme'];
$mobileno=$_POST['mobileno'];
$sql="update tblstudents set FullName=:fname,MobileNumber=:mobileno where StudentId=:sid";
$query = $dbh->prepare($sql);
$query->bindParam(':sid',$sid,PDO::PARAM_STR);
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
$query->execute();
echo '<script>alert("Your profile has been updated successfully!")</script>';
}

// Fetch profile data
$sid = $_SESSION['stdid'];
$sql = "SELECT StudentId, FullName, EmailId, MobileNumber, RegDate, UpdationDate, Status
        FROM tblstudents WHERE StudentId=:sid";
$query = $dbh->prepare($sql);
$query->bindParam(':sid', $sid, PDO::PARAM_STR);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - My Profile" />
    <title>LibraryHub | My Profile</title>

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

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8">
                <span class="inline-flex items-center rounded-full bg-indigo-100 text-indigo-700 px-4 py-1 text-sm font-medium mb-3">
                    <i class="fa fa-user mr-2"></i> Account Settings
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">My Profile</h1>
                <p class="mt-1 text-slate-500 text-sm">View and update your personal account information.</p>
            </div>

            <?php if($result): ?>
            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left — Profile Summary Card -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Avatar + Name Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white p-7 shadow-xl text-center">
                        <div class="inline-flex items-center justify-center h-20 w-20 rounded-full bg-white/20 mb-4 mx-auto">
                            <i class="fa fa-user" style="font-size:3rem; color:rgba(255,255,255,0.9);"></i>
                        </div>
                        <h2 class="font-serif text-xl font-bold">
                            <?php echo htmlentities($result->FullName); ?>
                        </h2>
                        <p class="text-blue-200 text-sm mt-1">
                            <?php echo htmlentities($result->EmailId); ?>
                        </p>

                        <!-- Status Badge -->
                        <div class="mt-4">
                            <?php if($result->Status == 1): ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-green-400/20 text-green-200 text-xs font-semibold px-4 py-1.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-green-400 animate-pulse"></span>
                                    Active Account
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-400/20 text-red-200 text-xs font-semibold px-4 py-1.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                    Account Blocked
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Account Info Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6 space-y-4">
                        <h3 class="font-semibold text-slate-700 text-sm uppercase tracking-wide">
                            Account Details
                        </h3>

                        <!-- Student ID -->
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-id-card-clip" style="color:#2563eb; font-size:0.85rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Student ID</p>
                                <p class="text-sm font-semibold text-slate-800 font-mono">
                                    <?php echo htmlentities($result->StudentId); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Registration Date -->
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                                <i class="fa fa-calendar" style="color:#16a34a; font-size:0.85rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Registered On</p>
                                <p class="text-sm font-semibold text-slate-800">
                                    <?php echo htmlentities($result->RegDate); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Last Updated -->
                        <?php if(!empty($result->UpdationDate)): ?>
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                                <i class="fa fa-refresh" style="color:#f59e0b; font-size:0.85rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Last Updated</p>
                                <p class="text-sm font-semibold text-slate-800">
                                    <?php echo htmlentities($result->UpdationDate); ?>
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Quick Links -->
                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <a href="issued-books.php"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-blue-50 transition group">
                                <i class="fa fa-list-alt" style="color:#2563eb; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-blue-600">
                                    My Issued Books
                                </span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs group-hover:text-blue-400"></i>
                            </a>
                            <a href="user-forgot-password.php"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-rose-50 transition group">
                                <i class="fa fa-key" style="color:#e11d48; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-rose-600">
                                    Change Password
                                </span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs group-hover:text-rose-400"></i>
                            </a>
                            <a href="dashboard.php"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-slate-50 transition group">
                                <i class="fa fa-home" style="color:#64748b; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">
                                    Back to Dashboard
                                </span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs group-hover:text-slate-500"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right — Edit Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-edit" style="color:#2563eb;"></i>
                                Edit Profile Information
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Update your name and mobile number. Email cannot be changed.
                            </p>
                        </div>

                        <form name="signup" method="post" class="space-y-6">

                            <!-- Full Name -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-user mr-2" style="color:#2563eb;"></i>Full Name
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="text"
                                    name="fullanme"
                                    value="<?php echo htmlentities($result->FullName); ?>"
                                    placeholder="Enter your full name"
                                    autocomplete="off"
                                    required
                                />
                            </div>

                            <!-- Mobile Number -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-phone mr-2" style="color:#2563eb;"></i>Mobile Number
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="text"
                                    name="mobileno"
                                    maxlength="10"
                                    value="<?php echo htmlentities($result->MobileNumber); ?>"
                                    placeholder="10-digit mobile number"
                                    autocomplete="off"
                                    required
                                />
                            </div>

                            <!-- Email (read-only) -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-envelope mr-2" style="color:#94a3b8;"></i>Email Address
                                    <span class="ml-2 text-xs font-normal text-slate-400 bg-slate-100 rounded-full px-2 py-0.5">
                                        <i class="fa fa-lock mr-1"></i>Read only
                                    </span>
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-400 cursor-not-allowed outline-none"
                                    type="email"
                                    name="email"
                                    value="<?php echo htmlentities($result->EmailId); ?>"
                                    autocomplete="off"
                                    readonly
                                />
                                <p class="mt-1.5 text-xs text-slate-400">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    Email is used for login and cannot be changed. Contact admin for assistance.
                                </p>
                            </div>

                            <!-- Divider -->
                            <div class="border-t border-slate-100 pt-4 flex flex-col sm:flex-row gap-3">

                                <!-- Update Button -->
                                <button
                                    type="submit"
                                    name="update"
                                    id="submit"
                                    class="flex-1 rounded-xl bg-blue-600 text-white py-3 font-semibold text-sm shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-save"></i> Save Changes
                                </button>

                                <!-- Cancel -->
                                <a href="dashboard.php"
                                   class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition flex items-center justify-center gap-2">
                                    <i class="fa fa-times"></i> Cancel
                                </a>

                            </div>

                        </form>
                    </div>
                </div>

            </div>
            <?php endif; ?>

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/custom.js"></script>

</body>
</html>
<?php } ?>