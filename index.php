<?php
session_start();
error_reporting(0);
include('includes/config.php');
if($_SESSION['login']!=''){
$_SESSION['login']='';
}
if(isset($_POST['login']))
{
$email=$_POST['emailid'];
$password=md5($_POST['password']);
$sql ="SELECT EmailId,Password,StudentId,Status FROM tblstudents WHERE EmailId=:email and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $email, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0)
{
 foreach ($results as $result) {
 $_SESSION['stdid']=$result->StudentId;
if($result->Status==1)
{
$_SESSION['login']=$_POST['emailid'];
echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else {
echo "<script>alert('Your Account Has been blocked. Please contact admin');</script>";
}
}
} 
else{
echo "<script>alert('Invalid Details');</script>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Modern Library Management System" />
    <meta name="author" content="" />
    <title>LibraryHub | Welcome</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <style>
        * {
            scroll-behavior: smooth;
        }
    </style>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef6ff',
                            100: '#d9ebff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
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
    <main class="relative overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-0 left-0 h-72 w-72 rounded-full bg-blue-200/30 blur-3xl"></div>
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-indigo-200/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            
            <!-- Hero Section -->
            <section class="grid lg:grid-cols-2 gap-10 items-center mb-16">
                <div>
                    <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-4 py-1 text-sm font-medium mb-5">
                        Smart Library Management
                    </span>
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-slate-900">
                        Discover, Borrow, and Manage Books with Ease
                    </h1>
                    <p class="mt-6 text-lg text-slate-600 leading-relaxed max-w-xl">
                        LibraryHub helps students and readers access their accounts, track borrowed books, and stay connected with the library in a faster and simpler way.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#ulogin" class="inline-flex items-center rounded-xl bg-blue-600 px-6 py-3 text-white font-semibold shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                            <i class="fa fa-sign-in mr-2"></i> User Login
                        </a>
                        <a href="signup.php" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-slate-700 font-semibold hover:bg-slate-100 transition">
                            <i class="fa fa-user-plus mr-2"></i> Create Account
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-4 max-w-lg">
                        <div class="rounded-2xl bg-white/70 backdrop-blur-sm border border-slate-200 p-4 shadow-sm">
                            <p class="text-2xl font-bold text-slate-900">10k+</p>
                            <p class="text-sm text-slate-500">Books Available</p>
                        </div>
                        <div class="rounded-2xl bg-white/70 backdrop-blur-sm border border-slate-200 p-4 shadow-sm">
                            <p class="text-2xl font-bold text-slate-900">2k+</p>
                            <p class="text-sm text-slate-500">Active Readers</p>
                        </div>
                        <div class="rounded-2xl bg-white/70 backdrop-blur-sm border border-slate-200 p-4 shadow-sm">
                            <p class="text-2xl font-bold text-slate-900">24/7</p>
                            <p class="text-sm text-slate-500">Easy Access</p>
                        </div>
                    </div>
                </div>

                <!-- Image Showcase -->
                <div class="relative">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="overflow-hidden rounded-3xl shadow-xl">
                                <img src="assets/img/1.jpg" alt="Library" class="h-64 w-full object-cover hover:scale-105 transition duration-500" />
                            </div>
                            <div class="overflow-hidden rounded-3xl shadow-xl">
                                <img src="assets/img/2.jpg" alt="Books" class="h-44 w-full object-cover hover:scale-105 transition duration-500" />
                            </div>
                        </div>
                        <div class="pt-8">
                            <div class="overflow-hidden rounded-3xl shadow-xl">
                                <img src="assets/img/3.jpg" alt="Reading" class="h-[29rem] w-full object-cover hover:scale-105 transition duration-500" />
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-xl border border-slate-200 px-5 py-4 hidden sm:block animate-bounce">
                        <p class="text-sm text-slate-500">Trusted by</p>
                        <p class="text-lg font-bold text-slate-900">Students & Libraries</p>
                    </div>
                </div>
            </section>

            <!-- Divider -->
            <div class="border-t border-slate-200 my-14"></div>

            <!-- Login Section -->
            <section id="ulogin" class="py-4">
                <div class="text-center mb-10">
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">
                        User Login
                    </h2>
                    <p class="mt-3 text-slate-600 text-base sm:text-lg">
                        Access your account to manage issued books, due dates, and library updates.
                    </p>
                </div>

                <div class="max-w-5xl mx-auto grid lg:grid-cols-2 gap-8 items-stretch">
                    <!-- Left Info Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white p-8 lg:p-10 shadow-2xl">
                        <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-white/15 mb-6">
                            <i class="fa fa-book text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Welcome Back to LibraryHub</h3>
                        <p class="text-blue-100 leading-relaxed mb-6">
                            Sign in to continue your reading journey. Track borrowed books, view due dates, and stay updated with library notices.
                        </p>

                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <i class="fa fa-check-circle mt-1 mr-3 text-blue-200"></i>
                                <span>Quick and secure account access</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fa fa-check-circle mt-1 mr-3 text-blue-200"></i>
                                <span>Manage borrowed and returned books easily</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fa fa-check-circle mt-1 mr-3 text-blue-200"></i>
                                <span>Recover your password anytime</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Login Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 lg:p-10">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold text-slate-900 flex items-center">
                                <i class="fa fa-sign-in text-blue-600 mr-3"></i> Login to Your Account
                            </h3>
                            <p class="mt-2 text-slate-500">
                                Enter your credentials below to continue.
                            </p>
                        </div>

                        <form role="form" method="post" class="space-y-5">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-envelope text-blue-600 mr-2"></i>Email Address
                                </label>
                                <input 
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="text"
                                    name="emailid"
                                    placeholder="Enter your email"
                                    required
                                    autocomplete="off"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-lock text-blue-600 mr-2"></i>Password
                                </label>
                                <input 
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="password"
                                    name="password"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="off"
                                />
                                <div class="mt-3 text-right">
                                    <a href="user-forgot-password.php" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                        <i class="fa fa-question-circle mr-1"></i> Forgot Password?
                                    </a>
                                </div>
                            </div>

                            <button 
                                type="submit"
                                name="login"
                                class="w-full rounded-xl bg-blue-600 text-white py-3.5 font-semibold shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition"
                            >
                                <i class="fa fa-sign-in mr-2"></i> Login Now
                            </button>

                            <div class="relative py-2">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-slate-200"></div>
                                </div>
                                <div class="relative flex justify-center">
                                    <span class="bg-white px-4 text-sm text-slate-400">New here?</span>
                                </div>
                            </div>

                            <a 
                                href="signup.php"
                                class="w-full inline-flex justify-center items-center rounded-xl border border-green-300 bg-green-50 text-green-700 py-3.5 font-semibold hover:bg-green-100 transition"
                            >
                                <i class="fa fa-user-plus mr-2"></i> Create New Account
                            </a>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <?php include('includes/footer.php'); ?>

</body>
</html>