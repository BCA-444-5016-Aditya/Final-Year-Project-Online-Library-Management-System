<?php
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['change']))
{
$password=md5($_POST['password']);
$newpassword=md5($_POST['newpassword']);
$email=$_SESSION['login'];
$sql ="SELECT Password FROM tblstudents WHERE EmailId=:email and Password=:password";
$query= $dbh->prepare($sql);
$query->bindParam(':email', $email, PDO::PARAM_STR);
$query->bindParam(':password', $password, PDO::PARAM_STR);
$query->execute();
if($query->rowCount() > 0)
{
$con="update tblstudents set Password=:newpassword where EmailId=:email";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
$chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
$msg="Your password has been changed successfully.";
}
else {
$error="Your current password is incorrect. Please try again.";  
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Change Password" />
    <title>LibraryHub | Change Password</title>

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

    <script>
        function valid() {
            if (document.chngpwd.newpassword.value !== document.chngpwd.confirmpassword.value) {
                showInlineError('Passwords do not match. Please re-enter your confirm password.');
                document.chngpwd.confirmpassword.focus();
                return false;
            }
            if (document.chngpwd.newpassword.value.length < 6) {
                showInlineError('New password must be at least 6 characters long.');
                document.chngpwd.newpassword.focus();
                return false;
            }
            return true;
        }

        function showInlineError(msg) {
            const el = document.getElementById('inlineError');
            const txt = document.getElementById('inlineErrorText');
            txt.textContent = msg;
            el.classList.remove('hidden');
        }

        // Live password match indicator
        function checkMatch() {
            const np  = document.getElementById('newpassword').value;
            const cp  = document.getElementById('confirmpassword').value;
            const ind = document.getElementById('matchIndicator');
            if (cp.length === 0) { ind.textContent = ''; return; }
            if (np === cp) {
                ind.textContent  = '✓ Passwords match';
                ind.className    = 'text-xs mt-1 text-green-600 font-medium';
            } else {
                ind.textContent  = '✗ Passwords do not match';
                ind.className    = 'text-xs mt-1 text-red-500 font-medium';
            }
        }

        // Password strength meter
        function checkStrength() {
            const pw   = document.getElementById('newpassword').value;
            const bar  = document.getElementById('strengthBar');
            const lbl  = document.getElementById('strengthLabel');
            let score  = 0;
            if (pw.length >= 6)  score++;
            if (pw.length >= 10) score++;
            if (/[A-Z]/.test(pw)) score++;
            if (/[0-9]/.test(pw)) score++;
            if (/[^A-Za-z0-9]/.test(pw)) score++;

            const levels = [
                { w:'0%',   color:'bg-slate-200', label:'',          lc:'text-slate-400'  },
                { w:'20%',  color:'bg-red-400',   label:'Very Weak',  lc:'text-red-500'    },
                { w:'40%',  color:'bg-orange-400',label:'Weak',       lc:'text-orange-500' },
                { w:'60%',  color:'bg-amber-400', label:'Fair',       lc:'text-amber-500'  },
                { w:'80%',  color:'bg-blue-400',  label:'Strong',     lc:'text-blue-500'   },
                { w:'100%', color:'bg-green-500', label:'Very Strong',lc:'text-green-600'  },
            ];
            const lvl = levels[score];
            bar.style.width      = lvl.w;
            bar.className        = `h-full rounded-full transition-all duration-500 ${lvl.color}`;
            lbl.textContent      = lvl.label;
            lbl.className        = `text-xs font-semibold ${lvl.lc}`;
            checkMatch();
        }

        // Toggle password visibility
        function toggleVisibility(inputId, iconId) {
            const inp  = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (inp.type === 'password') {
                inp.type      = 'text';
                icon.className = 'fa fa-eye-slash';
            } else {
                inp.type      = 'password';
                icon.className = 'fa fa-eye';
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
                <span class="inline-flex items-center rounded-full bg-rose-100 text-rose-700 px-4 py-1 text-sm font-medium mb-3">
                    <i class="fa fa-lock mr-2"></i> Security Settings
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Change Password</h1>
                <p class="mt-1 text-slate-500 text-sm">Keep your account secure by using a strong, unique password.</p>
            </div>

            <!-- Alert Messages -->
            <?php if(!empty($error)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-red-50 border border-red-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa fa-times-circle" style="color:#e11d48;"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-700 text-sm">Error</p>
                    <p class="text-red-600 text-sm mt-0.5"><?php echo htmlentities($error); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <?php if(!empty($msg)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-green-50 border border-green-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa fa-check-circle" style="color:#16a34a;"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-700 text-sm">Success</p>
                    <p class="text-green-600 text-sm mt-0.5"><?php echo htmlentities($msg); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- JS inline error -->
            <div id="inlineError" class="hidden mb-6 flex items-start gap-3 rounded-2xl bg-red-50 border border-red-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa fa-exclamation-circle" style="color:#e11d48;"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-700 text-sm">Validation Error</p>
                    <p class="text-red-600 text-sm mt-0.5" id="inlineErrorText"></p>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left — Tips Card -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Security Icon Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 text-white p-7 shadow-xl">
                        <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-white/15 mb-5">
                            <i class="fa fa-shield" style="font-size:1.5rem;"></i>
                        </div>
                        <h3 class="font-serif text-lg font-bold mb-2">Secure Your Account</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">
                            A strong password protects your library account and personal borrowing data.
                        </p>
                    </div>

                    <!-- Tips Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            Password Tips
                        </h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Use at least 8 characters
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Mix uppercase and lowercase letters
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Include numbers and symbols
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Avoid using your name or email
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#16a34a;"></i>
                                Don't reuse old passwords
                            </li>
                        </ul>

                        <!-- Quick Links -->
                        <div class="mt-6 pt-5 border-t border-slate-100 space-y-2">
                            <a href="user-profile.php"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-indigo-50 transition group">
                                <i class="fa fa-user" style="color:#4f46e5; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-indigo-600">My Profile</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs group-hover:text-indigo-400"></i>
                            </a>
                            <a href="dashboard.php"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-slate-50 transition group">
                                <i class="fa fa-home" style="color:#64748b; font-size:0.85rem;"></i>
                                <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Dashboard</span>
                                <i class="fa fa-chevron-right ml-auto text-slate-300 text-xs group-hover:text-slate-500"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right — Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-key" style="color:#e11d48;"></i>
                                Update Your Password
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Enter your current password to verify, then set a new one.
                            </p>
                        </div>

                        <form role="form" method="post" name="chngpwd" onsubmit="return valid();" class="space-y-5">

                            <!-- Current Password -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-lock mr-2" style="color:#2563eb;"></i>Current Password
                                </label>
                                <div class="relative">
                                    <input
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-12 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                        type="password"
                                        id="currentpassword"
                                        name="password"
                                        placeholder="Enter your current password"
                                        autocomplete="off"
                                        required
                                    />
                                    <button type="button"
                                        onclick="toggleVisibility('currentpassword','eyeIcon1')"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition">
                                        <i class="fa fa-eye" id="eyeIcon1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Divider -->
                            <div class="border-t border-slate-100 pt-1"></div>

                            <!-- New Password -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-lock mr-2" style="color:#2563eb;"></i>New Password
                                </label>
                                <div class="relative">
                                    <input
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-12 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                        type="password"
                                        id="newpassword"
                                        name="newpassword"
                                        placeholder="Create a strong new password"
                                        autocomplete="off"
                                        oninput="checkStrength()"
                                        required
                                    />
                                    <button type="button"
                                        onclick="toggleVisibility('newpassword','eyeIcon2')"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition">
                                        <i class="fa fa-eye" id="eyeIcon2"></i>
                                    </button>
                                </div>

                                <!-- Strength Meter -->
                                <div class="mt-2.5">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs text-slate-400">Password strength</span>
                                        <span id="strengthLabel" class="text-xs font-semibold text-slate-400"></span>
                                    </div>
                                    <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div id="strengthBar" class="h-full rounded-full bg-slate-200 transition-all duration-500" style="width:0%"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-lock mr-2" style="color:#2563eb;"></i>Confirm New Password
                                </label>
                                <div class="relative">
                                    <input
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-12 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                        type="password"
                                        id="confirmpassword"
                                        name="confirmpassword"
                                        placeholder="Re-enter your new password"
                                        autocomplete="off"
                                        oninput="checkMatch()"
                                        required
                                    />
                                    <button type="button"
                                        onclick="toggleVisibility('confirmpassword','eyeIcon3')"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition">
                                        <i class="fa fa-eye" id="eyeIcon3"></i>
                                    </button>
                                </div>
                                <p id="matchIndicator" class="text-xs mt-1"></p>
                            </div>

                            <!-- Buttons -->
                            <div class="border-t border-slate-100 pt-4 flex flex-col sm:flex-row gap-3">
                                <button
                                    type="submit"
                                    name="change"
                                    class="flex-1 rounded-xl bg-rose-600 text-white py-3 font-semibold text-sm shadow-lg shadow-rose-600/20 hover:bg-rose-700 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-key"></i> Change Password
                                </button>
                                <a href="dashboard.php"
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

    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/custom.js"></script>

</body>
</html>
<?php } ?>