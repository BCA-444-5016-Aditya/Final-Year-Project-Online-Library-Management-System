<?php
session_start();
error_reporting(0);
include('includes/config.php');
if($_SESSION['alogin']!=''){
$_SESSION['alogin']='';
}
if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=md5($_POST['password']);
$sql ="SELECT UserName,Password FROM admin WHERE UserName=:username and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':username', $username, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0)
{
$_SESSION['alogin']=$_POST['username'];
echo "<script type='text/javascript'> document.location ='admin/dashboard.php'; </script>";
} else{
echo "<script>alert('Invalid Details');</script>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub Admin Panel" />
    <title>LibraryHub | Admin Login</title>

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

    <!-- Header -->
    <?php include('includes/header.php'); ?>

    <!-- Page Wrapper -->
    <main class="relative overflow-hidden min-h-screen">

        <!-- Background Decorations -->
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-0 left-0 h-72 w-72 rounded-full bg-blue-200/30 blur-3xl"></div>
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-indigo-200/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">

            <!-- Page Heading -->
            <div class="text-center mb-10">
                <span class="inline-flex items-center rounded-full bg-red-100 text-red-700 px-4 py-1 text-sm font-medium mb-4">
                    <i class="fa fa-shield mr-2"></i> Restricted Area
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">
                    Admin Login
                </h2>
                <p class="mt-3 text-slate-600 text-base sm:text-lg">
                    Authorized personnel only. Please sign in to access the admin dashboard.
                </p>
            </div>

            <!-- Login Section -->
            <div class="max-w-5xl mx-auto grid lg:grid-cols-2 gap-8 items-stretch">

                <!-- Left Info Card -->
                <div class="rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 text-white p-8 lg:p-10 shadow-2xl">
                    <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-white/15 mb-6">
                        <i class="fa fa-user text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Admin Control Panel</h3>
                    <p class="text-slate-300 leading-relaxed mb-6">
                        Welcome to the LibraryHub admin portal. Manage students, books, issues, and library operations from one place.
                    </p>

                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i class="fa fa-check-circle mt-1 mr-3 text-slate-400"></i>
                            <span>Manage books, categories, and inventory</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fa fa-check-circle mt-1 mr-3 text-slate-400"></i>
                            <span>View and control student accounts</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fa fa-check-circle mt-1 mr-3 text-slate-400"></i>
                            <span>Track book issues, returns, and due dates</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fa fa-check-circle mt-1 mr-3 text-slate-400"></i>
                            <span>Post notices and manage library reports</span>
                        </li>
                    </ul>

                    <!-- Divider -->
                    <div class="mt-8 pt-8 border-t border-white/10">
                        <p class="text-sm text-slate-400">
                            <i class="fa fa-lock mr-2"></i>This portal is secured and intended for authorized admins only.
                        </p>
                    </div>
                </div>

                <!-- Login Form Card -->
                <div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 lg:p-10">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-slate-900 flex items-center">
                            <i class="fa fa-sign-in text-slate-700 mr-3"></i> Sign In
                        </h3>
                        <p class="mt-2 text-slate-500">
                            Enter your admin credentials to continue.
                        </p>
                    </div>

                    <form role="form" method="post" class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fa fa-user text-slate-600 mr-2"></i>Username
                            </label>
                            <input
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:ring-4 focus:ring-slate-100 focus:border-slate-500 transition"
                                type="text"
                                name="username"
                                placeholder="Enter admin username"
                                required
                                autocomplete="off"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fa fa-lock text-slate-600 mr-2"></i>Password
                            </label>
                            <input
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:ring-4 focus:ring-slate-100 focus:border-slate-500 transition"
                                type="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="off"
                            />
                        </div>

                        <button
                            type="submit"
                            name="login"
                            class="w-full rounded-xl bg-slate-800 text-white py-3.5 font-semibold shadow-lg shadow-slate-800/20 hover:bg-slate-900 transition"
                        >
                            <i class="fa fa-sign-in mr-2"></i> Login to Admin Panel
                        </button>

                        <div class="relative py-2">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-slate-200"></div>
                            </div>
                            <div class="relative flex justify-center">
                                <span class="bg-white px-4 text-sm text-slate-400">Not an admin?</span>
                            </div>
                        </div>

                        <a
                            href="index.php"
                            class="w-full inline-flex justify-center items-center rounded-xl border border-blue-300 bg-blue-50 text-blue-700 py-3.5 font-semibold hover:bg-blue-100 transition"
                        >
                            <i class="fa fa-arrow-left mr-2"></i> Back to User Login
                        </a>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include('includes/footer.php'); ?>

</body>
</html>