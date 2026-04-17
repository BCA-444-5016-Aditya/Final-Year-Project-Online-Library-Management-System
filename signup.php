<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(isset($_POST['signup']))
{
$count_my_page = ("studentid.txt");
$hits = file($count_my_page);
$hits[0] ++;
$fp = fopen($count_my_page , "w");
fputs($fp , "$hits[0]");
fclose($fp); 
$StudentId= $hits[0];   
$fname=$_POST['fullanme'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email']; 
$password=md5($_POST['password']); 
$status=1;
$sql="INSERT INTO tblstudents(StudentId,FullName,MobileNumber,EmailId,Password,Status) VALUES(:StudentId,:fname,:mobileno,:email,:password,:status)";
$query = $dbh->prepare($sql);
$query->bindParam(':StudentId',$StudentId,PDO::PARAM_STR);
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':password',$password,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
echo '<script>alert("Registration successful! Your student ID is: '.$StudentId.'");</script>';
}
else 
{
echo "<script>alert('Something went wrong. Please try again');</script>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Student Signup" />
    <title>LibraryHub | Create Account</title>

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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function valid() {
            if (document.signup.password.value != document.signup.confirmpassword.value) {
                alert("Password and Confirm Password fields do not match!");
                document.signup.confirmpassword.focus();
                return false;
            }
            return true;
        }

        function checkAvailability() {
            $("#loaderIcon").show();
            $("#user-availability-status").html('');
            $.ajax({
                url: "check_availability.php",
                data: 'emailid=' + $("#emailid").val(),
                type: "POST",
                success: function(data) {
                    $("#user-availability-status").html(data);
                    $("#loaderIcon").hide();
                },
                error: function() {
                    $("#loaderIcon").hide();
                }
            });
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
                <span class="inline-flex items-center rounded-full bg-green-100 text-green-700 px-4 py-1 text-sm font-medium mb-4">
                    <i class="fa fa-user-plus mr-2"></i> New Student Registration
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">
                    Create Your Account
                </h2>
                <p class="mt-3 text-slate-600 text-base sm:text-lg">
                    Join LibraryHub and start your reading journey today.
                </p>
            </div>

            <!-- Main Grid -->
            <div class="max-w-5xl mx-auto grid lg:grid-cols-5 gap-8 items-start">

                <!-- Left Info Panel (2 cols) -->
                <div class="lg:col-span-2 rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white p-8 shadow-2xl">
                    <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-white/15 mb-6">
                        <i class="fa fa-graduation-cap text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Join LibraryHub</h3>
                    <p class="text-blue-100 leading-relaxed mb-8 text-sm">
                        Create your free student account and get instant access to thousands of books, track your borrowing history, and never miss a due date.
                    </p>

                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <i class="fa fa-check-circle mt-0.5 text-blue-200 shrink-0"></i>
                            <span>Access your personal reading dashboard</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa fa-check-circle mt-0.5 text-blue-200 shrink-0"></i>
                            <span>Track borrowed books and due dates</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa fa-check-circle mt-0.5 text-blue-200 shrink-0"></i>
                            <span>Get library notices and updates</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa fa-check-circle mt-0.5 text-blue-200 shrink-0"></i>
                            <span>Search 10,000+ books in the catalog</span>
                        </li>
                    </ul>

                    <!-- Stats -->
                    <div class="mt-10 pt-8 border-t border-white/20 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-2xl font-bold">10k+</p>
                            <p class="text-xs text-blue-200 mt-0.5">Books Available</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">2k+</p>
                            <p class="text-xs text-blue-200 mt-0.5">Active Readers</p>
                        </div>
                    </div>
                </div>

                <!-- Right Form Card (3 cols) -->
                <div class="lg:col-span-3 rounded-3xl bg-white border border-slate-200 shadow-xl p-8 lg:p-10">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-slate-900 flex items-center">
                            <i class="fa fa-user-plus text-blue-600 mr-3"></i> Registration Form
                        </h3>
                        <p class="mt-1 text-slate-500 text-sm">Fill in your details below. All fields are required.</p>
                    </div>

                    <form name="signup" method="post" onSubmit="return valid();" class="space-y-5">

                        <!-- Full Name -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fa fa-user text-blue-600 mr-2"></i>Full Name
                            </label>
                            <input
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                type="text"
                                name="fullanme"
                                placeholder="Enter your full name"
                                autocomplete="off"
                                required
                            />
                        </div>

                        <!-- Mobile + Email -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-phone text-blue-600 mr-2"></i>Mobile Number
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="text"
                                    name="mobileno"
                                    maxlength="10"
                                    placeholder="10-digit number"
                                    autocomplete="off"
                                    required
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-envelope text-blue-600 mr-2"></i>Email Address
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="email"
                                    name="email"
                                    id="emailid"
                                    onBlur="checkAvailability()"
                                    placeholder="your@email.com"
                                    autocomplete="off"
                                    required
                                />
                                <div class="mt-1 text-sm flex items-center gap-2">
                                    <span id="loaderIcon" style="display:none;">
                                        <i class="fa fa-spinner fa-spin text-blue-500"></i>
                                    </span>
                                    <span id="user-availability-status"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Password + Confirm -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-lock text-blue-600 mr-2"></i>Password
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="password"
                                    name="password"
                                    placeholder="Create a strong password"
                                    autocomplete="off"
                                    required
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-lock text-blue-600 mr-2"></i>Confirm Password
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                    type="password"
                                    name="confirmpassword"
                                    placeholder="Re-enter your password"
                                    autocomplete="off"
                                    required
                                />
                            </div>
                        </div>

                        <!-- Terms note -->
                        <p class="text-xs text-slate-400 pt-1">
                            <i class="fa fa-info-circle mr-1"></i>
                            By creating an account, you agree to follow the library's borrowing and usage policies.
                        </p>

                        <!-- Divider -->
                        <div class="border-t border-slate-100 pt-4 space-y-3">
                            <!-- Submit -->
                            <button
                                type="submit"
                                name="signup"
                                id="submit"
                                class="w-full rounded-xl bg-blue-600 text-white py-3.5 font-semibold shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition"
                            >
                                <i class="fa fa-user-plus mr-2"></i> Create My Account
                            </button>

                            <!-- Divider -->
                            <div class="relative py-1">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-slate-200"></div>
                                </div>
                                <div class="relative flex justify-center">
                                    <span class="bg-white px-4 text-sm text-slate-400">Already have an account?</span>
                                </div>
                            </div>

                            <!-- Back to Login -->
                            <a
                                href="index.php"
                                class="w-full inline-flex justify-center items-center rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3.5 font-semibold hover:bg-slate-100 transition"
                            >
                                <i class="fa fa-sign-in mr-2"></i> Login to Existing Account
                            </a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include('includes/footer.php'); ?>

    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>