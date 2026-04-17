<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

// Block student
if(isset($_GET['inid']))
{
$id     = $_GET['inid'];
$status = 0;
$sql    = "UPDATE tblstudents SET Status=:status WHERE id=:id";
$query  = $dbh->prepare($sql);
$query->bindParam(':id',     $id,     PDO::PARAM_STR);
$query->bindParam(':status', $status, PDO::PARAM_STR);
$query->execute();
$_SESSION['smsg'] = "Student account has been blocked.";
header('location:reg-students.php');
exit();
}

// Activate student
if(isset($_GET['id']))
{
$id     = $_GET['id'];
$status = 1;
$sql    = "UPDATE tblstudents SET Status=:status WHERE id=:id";
$query  = $dbh->prepare($sql);
$query->bindParam(':id',     $id,     PDO::PARAM_STR);
$query->bindParam(':status', $status, PDO::PARAM_STR);
$query->execute();
$_SESSION['smsg'] = "Student account has been activated.";
header('location:reg-students.php');
exit();
}

// Fetch all students
$sql   = "SELECT * FROM tblstudents ORDER BY id DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results     = $query->fetchAll(PDO::FETCH_OBJ);
$totalStds   = $query->rowCount();

// Summary counts
$activeCount  = 0;
$blockedCount = 0;
foreach($results as $r) {
    if($r->Status == 1) $activeCount++;
    else $blockedCount++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Registered Students" />
    <title>LibraryHub | Registered Students</title>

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
                    <span class="inline-flex items-center rounded-full bg-indigo-100 text-indigo-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-users mr-2"></i> Student Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Registered Students</h1>
                    <p class="mt-1 text-slate-500 text-sm">Manage student accounts — activate, block, or view borrowing history.</p>
                </div>
                <a href="dashboard.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            <!-- Flash Message -->
            <?php if(!empty($_SESSION['smsg'])): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-green-50 border border-green-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                    <i class="fa fa-check-circle" style="color:#16a34a;"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-700 text-sm">Success</p>
                    <p class="text-green-600 text-sm mt-0.5"><?php echo htmlentities($_SESSION['smsg']); ?></p>
                </div>
            </div>
            <?php $_SESSION['smsg'] = ''; endif; ?>

            <!-- Summary Cards -->
            <div class="grid grid-cols-3 gap-5 mb-8">

                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-users" style="color:#4f46e5; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalStds; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Total Students</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-green-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-check-circle" style="color:#16a34a; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $activeCount; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Active</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-red-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                        <i class="fa fa-ban" style="color:#e11d48; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $blockedCount; ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">Blocked</p>
                    </div>
                </div>

            </div>

            <!-- Search + Filter -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <div class="relative flex-1 max-w-sm">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        id="studentSearch"
                        placeholder="Search by name, email, ID..."
                        onkeyup="filterRows()"
                        class="w-full rounded-xl border border-slate-300 bg-white pl-11 pr-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm"
                    />
                </div>
                <select id="statusFilter" onchange="filterRows()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition shadow-sm">
                    <option value="all">All Status</option>
                    <option value="active">Active</option>
                    <option value="blocked">Blocked</option>
                </select>
            </div>

            <!-- Table Card -->
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">

                <!-- Table Header Bar -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i class="fa fa-list" style="color:#4f46e5;"></i> Student Records
                    </h2>
                    <span class="text-xs text-slate-400">
                        <?php echo $totalStds; ?> student<?php echo $totalStds != 1 ? 's' : ''; ?> registered
                    </span>
                </div>

                <?php if($totalStds > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="studentsTable">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-left">
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">#</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Student</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Student ID</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Contact</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Reg Date</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                                <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php $cnt = 1; foreach($results as $result):
                                $isActive = $result->Status == 1;
                            ?>
                            <tr class="student-row hover:bg-slate-50 transition"
                                data-status="<?php echo $isActive ? 'active' : 'blocked'; ?>"
                                data-name="<?php echo strtolower(htmlentities($result->FullName)); ?>"
                                data-email="<?php echo strtolower(htmlentities($result->EmailId)); ?>"
                                data-sid="<?php echo strtolower(htmlentities($result->StudentId)); ?>">

                                <!-- # -->
                                <td class="px-5 py-4 text-slate-400 font-medium"><?php echo $cnt; ?></td>

                                <!-- Student -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-xl <?php echo $isActive ? 'bg-indigo-50' : 'bg-slate-100'; ?> flex items-center justify-center shrink-0">
                                            <i class="fa fa-user" style="color:<?php echo $isActive ? '#4f46e5' : '#94a3b8'; ?>; font-size:0.9rem;"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800 text-sm">
                                                <?php echo htmlentities($result->FullName); ?>
                                            </p>
                                            <p class="text-xs text-slate-400">
                                                <?php echo htmlentities($result->EmailId); ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Student ID -->
                                <td class="px-5 py-4">
                                    <span class="font-mono text-xs bg-slate-100 text-slate-600 rounded-lg px-2.5 py-1.5 font-medium">
                                        <?php echo htmlentities($result->StudentId); ?>
                                    </span>
                                </td>

                                <!-- Contact -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-1.5 text-slate-600 text-xs">
                                        <i class="fa fa-phone" style="color:#94a3b8;"></i>
                                        <?php echo htmlentities($result->MobileNumber); ?>
                                    </div>
                                </td>

                                <!-- Reg Date -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-1.5 text-slate-600 text-xs">
                                        <i class="fa fa-calendar" style="color:#94a3b8;"></i>
                                        <?php echo htmlentities($result->RegDate); ?>
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="px-5 py-4">
                                    <?php if($isActive): ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                            Active
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 text-red-600 text-xs font-semibold px-3 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Blocked
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2 flex-wrap">

                                        <?php if($isActive): ?>
                                        <a href="reg-students.php?inid=<?php echo htmlentities($result->id); ?>"
                                           style="text-decoration:none;"
                                           onclick="return confirmBlock('<?php echo htmlentities($result->FullName); ?>')"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 px-3 py-2 text-xs font-semibold transition">
                                            <i class="fa fa-ban"></i> Block
                                        </a>
                                        <?php else: ?>
                                        <a href="reg-students.php?id=<?php echo htmlentities($result->id); ?>"
                                           style="text-decoration:none;"
                                           onclick="return confirmActivate('<?php echo htmlentities($result->FullName); ?>')"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-green-50 text-green-700 hover:bg-green-100 px-3 py-2 text-xs font-semibold transition">
                                            <i class="fa fa-check-circle"></i> Activate
                                        </a>
                                        <?php endif; ?>

                                        <a href="student-history.php?stdid=<?php echo htmlentities($result->StudentId); ?>"
                                           style="text-decoration:none;"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-2 text-xs font-semibold transition">
                                            <i class="fa fa-history"></i> History
                                        </a>

                                    </div>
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
                    <p class="font-semibold text-slate-600">No matching students</p>
                    <p class="text-slate-400 text-sm mt-1">Try a different search or filter.</p>
                </div>

                <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-24 px-6">
                    <div class="inline-flex items-center justify-center h-24 w-24 rounded-3xl bg-indigo-50 mb-6 mx-auto">
                        <i class="fa fa-users" style="font-size:2.5rem; color:#4f46e5;"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-slate-700">No Students Registered Yet</h3>
                    <p class="text-slate-400 mt-2 text-sm max-w-xs mx-auto">
                        Student accounts will appear here once they sign up.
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

    <!-- Block Confirmation Modal -->
    <div id="blockModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center">
            <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-red-100 mb-4 mx-auto">
                <i class="fa fa-ban" style="font-size:1.5rem; color:#e11d48;"></i>
            </div>
            <h3 class="font-serif text-xl font-bold text-slate-900 mb-2">Block Student?</h3>
            <p class="text-slate-500 text-sm mb-1">You are about to block:</p>
            <p class="font-semibold text-slate-800 text-sm mb-5" id="blockStudentName"></p>
            <p class="text-xs text-red-500 mb-6">The student will not be able to log in until reactivated.</p>
            <div class="flex gap-3">
                <button onclick="closeModal('blockModal')"
                    class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition">
                    Cancel
                </button>
                <a id="confirmBlockBtn" href="#" style="text-decoration:none;"
                   class="flex-1 rounded-xl bg-red-600 text-white py-3 font-semibold text-sm hover:bg-red-700 transition flex items-center justify-center gap-2">
                    <i class="fa fa-ban"></i> Block
                </a>
            </div>
        </div>
    </div>

    <!-- Activate Confirmation Modal -->
    <div id="activateModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center">
            <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-green-100 mb-4 mx-auto">
                <i class="fa fa-check-circle" style="font-size:1.5rem; color:#16a34a;"></i>
            </div>
            <h3 class="font-serif text-xl font-bold text-slate-900 mb-2">Activate Student?</h3>
            <p class="text-slate-500 text-sm mb-1">You are about to activate:</p>
            <p class="font-semibold text-slate-800 text-sm mb-5" id="activateStudentName"></p>
            <p class="text-xs text-green-600 mb-6">The student will be able to log in immediately.</p>
            <div class="flex gap-3">
                <button onclick="closeModal('activateModal')"
                    class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition">
                    Cancel
                </button>
                <a id="confirmActivateBtn" href="#" style="text-decoration:none;"
                   class="flex-1 rounded-xl bg-green-600 text-white py-3 font-semibold text-sm hover:bg-green-700 transition flex items-center justify-center gap-2">
                    <i class="fa fa-check-circle"></i> Activate
                </a>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>

    <script>
        // Block modal
        function confirmBlock(name) {
            document.getElementById('blockStudentName').textContent = '"' + name + '"';
            const modal = document.getElementById('blockModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return false;
        }

        // Activate modal
        function confirmActivate(name) {
            document.getElementById('activateStudentName').textContent = '"' + name + '"';
            const modal = document.getElementById('activateModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return false;
        }

        // Close modal
        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Wire action link hrefs to modal confirm buttons
        document.querySelectorAll('a[onclick]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                if(href.includes('inid=')) {
                    document.getElementById('confirmBlockBtn').setAttribute('href', href);
                } else if(href.includes('?id=')) {
                    document.getElementById('confirmActivateBtn').setAttribute('href', href);
                }
            });
        });

        // Close modals on backdrop click
        ['blockModal','activateModal'].forEach(function(id) {
            document.getElementById(id).addEventListener('click', function(e) {
                if(e.target === this) closeModal(id);
            });
        });

        // Live search + filter
        function filterRows() {
            const term   = document.getElementById('studentSearch').value.toLowerCase();
            const status = document.getElementById('statusFilter').value;
            const rows   = document.querySelectorAll('.student-row');
            let visible  = 0;

            rows.forEach(row => {
                const nameMatch  = row.dataset.name.includes(term);
                const emailMatch = row.dataset.email.includes(term);
                const sidMatch   = row.dataset.sid.includes(term);
                const statMatch  = status === 'all' || row.dataset.status === status;
                const show = (nameMatch || emailMatch || sidMatch) && statMatch;

                row.style.display = show ? '' : 'none';
                if(show) visible++;
            });

            document.getElementById('noResults').classList.toggle('hidden', visible > 0);
        }
    </script>

</body>
</html>
<?php } ?>