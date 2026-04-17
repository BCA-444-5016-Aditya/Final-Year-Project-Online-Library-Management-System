<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

if(isset($_POST['update']))
{
$bookid   = intval($_GET['bookid']);
$bookimg  = $_FILES["bookpic"]["name"];
$cimage   = $_POST['curremtimage'];
$cpath    = "bookimg/" . $cimage;

$extension        = strtolower(substr($bookimg, strrpos($bookimg, '.')));
$allowed_extensions = ['.jpg', '.jpeg', '.png', '.gif'];

if(!in_array($extension, $allowed_extensions)) {
    $error = "Invalid format. Only JPG, JPEG, PNG or GIF allowed.";
} else {
    $imgnewname = md5($bookimg . time()) . $extension;
    move_uploaded_file($_FILES["bookpic"]["tmp_name"], "bookimg/" . $imgnewname);

    $sql = "UPDATE tblbooks SET bookImage=:imgnewname WHERE id=:bookid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':imgnewname', $imgnewname, PDO::PARAM_STR);
    $query->bindParam(':bookid',     $bookid,     PDO::PARAM_STR);
    $query->execute();

    // Delete old image safely
    if(!empty($cimage) && file_exists($cpath)) {
        unlink($cpath);
    }

    $_SESSION['msg'] = "Book cover updated successfully.";
    header('location:manage-books.php');
    exit();
}
}

// Fetch book details
$bookid = intval($_GET['bookid']);
$sql    = "SELECT tblbooks.BookName, tblbooks.id AS bookid, tblbooks.bookImage,
                  tblcategory.CategoryName, tblauthors.AuthorName
           FROM tblbooks
           JOIN tblcategory ON tblcategory.id = tblbooks.CatId
           JOIN tblauthors  ON tblauthors.id  = tblbooks.AuthorId
           WHERE tblbooks.id = :bookid";
$query  = $dbh->prepare($sql);
$query->bindParam(':bookid', $bookid, PDO::PARAM_STR);
$query->execute();
$book = $query->fetch(PDO::FETCH_OBJ);

if(!$book) {
    header('location:manage-books.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Change Book Cover" />
    <title>LibraryHub | Change Book Cover</title>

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

    <script>
        // Live new image preview
        function previewNew(input) {
            const preview     = document.getElementById('newPreview');
            const placeholder = document.getElementById('newPlaceholder');
            const filename    = document.getElementById('fileName');

            if(input.files && input.files[0]) {
                const file   = input.files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
                filename.textContent = file.name;
                document.getElementById('fileInfo').classList.remove('hidden');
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
            <div class="absolute top-40 right-0 h-80 w-80 rounded-full bg-blue-200/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-slate-200/30 blur-3xl"></div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-image mr-2"></i> Book Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Change Book Cover</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Updating cover image for
                        <span class="font-semibold text-slate-700">"<?php echo htmlentities($book->BookName); ?>"</span>
                    </p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="edit-book.php?bookid=<?php echo htmlentities($book->bookid); ?>"
                       style="text-decoration:none;"
                       class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm">
                        <i class="fa fa-edit"></i> Edit Book
                    </a>
                    <a href="manage-books.php" style="text-decoration:none;"
                       class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <!-- Error Alert -->
            <?php if(!empty($error)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-red-50 border border-red-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <i class="fa fa-times-circle" style="color:#e11d48;"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-700 text-sm">Invalid File</p>
                    <p class="text-red-600 text-sm mt-0.5"><?php echo htmlentities($error); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left: Book Info + Current Cover -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Book Info Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 text-white p-6 shadow-xl">
                        <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-4">
                            <i class="fa fa-book mr-1"></i> Book Details
                        </p>

                        <!-- Current Cover -->
                        <div class="rounded-2xl overflow-hidden bg-slate-600 border border-white/10 mb-4"
                             style="height:180px;">
                            <?php if(!empty($book->bookImage) && file_exists("bookimg/" . $book->bookImage)): ?>
                                <img src="bookimg/<?php echo htmlentities($book->bookImage); ?>"
                                     alt="<?php echo htmlentities($book->BookName); ?>"
                                     id="currentCover"
                                     class="h-full w-full object-cover" />
                            <?php else: ?>
                                <div class="h-full flex flex-col items-center justify-center gap-2 text-slate-400">
                                    <i class="fa fa-book" style="font-size:2.5rem;"></i>
                                    <p class="text-xs">No image</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <h3 class="font-serif font-bold text-base leading-snug">
                            <?php echo htmlentities($book->BookName); ?>
                        </h3>
                        <p class="text-slate-300 text-xs mt-1 flex items-center gap-1.5">
                            <i class="fa fa-user" style="font-size:0.7rem;"></i>
                            <?php echo htmlentities($book->AuthorName); ?>
                        </p>
                        <p class="text-slate-400 text-xs mt-1 flex items-center gap-1.5">
                            <i class="fa fa-tag" style="font-size:0.7rem;"></i>
                            <?php echo htmlentities($book->CategoryName); ?>
                        </p>

                        <div class="mt-4 pt-4 border-t border-white/10">
                            <p class="text-xs text-slate-400">Book ID</p>
                            <p class="text-sm font-mono font-semibold text-white mt-0.5">
                                #<?php echo htmlentities($book->bookid); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Tips Card -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h4 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            Image Guidelines
                        </h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#2563eb;"></i>
                                JPG, JPEG, PNG or GIF only
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#2563eb;"></i>
                                Use a clear front cover image
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#2563eb;"></i>
                                Portrait orientation works best
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <i class="fa fa-check-circle mt-0.5 shrink-0" style="color:#2563eb;"></i>
                                Old cover will be deleted automatically
                            </li>
                        </ul>
                    </div>

                </div>

                <!-- Right: Upload Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-upload" style="color:#2563eb;"></i>
                                Upload New Cover Image
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                The current cover will be replaced and permanently deleted.
                            </p>
                        </div>

                        <form role="form" method="post"
                              enctype="multipart/form-data" class="space-y-6">

                            <input type="hidden" name="curremtimage"
                                   value="<?php echo htmlentities($book->bookImage); ?>" />

                            <!-- Before / After Preview -->
                            <div class="grid sm:grid-cols-2 gap-4">

                                <!-- Current -->
                                <div>
                                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">
                                        <i class="fa fa-image mr-1"></i> Current Cover
                                    </p>
                                    <div class="rounded-2xl overflow-hidden bg-slate-100 border-2 border-slate-200"
                                         style="height:200px;">
                                        <?php if(!empty($book->bookImage) && file_exists("bookimg/" . $book->bookImage)): ?>
                                            <img src="bookimg/<?php echo htmlentities($book->bookImage); ?>"
                                                 alt="Current"
                                                 class="h-full w-full object-cover opacity-60" />
                                        <?php else: ?>
                                            <div class="h-full flex items-center justify-center text-slate-300">
                                                <i class="fa fa-image" style="font-size:2.5rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="absolute inset-0 flex items-end justify-center pb-3 pointer-events-none">
                                            <span class="rounded-full bg-slate-800/70 text-white text-xs font-semibold px-3 py-1">
                                                Will be deleted
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- New Preview -->
                                <div>
                                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">
                                        <i class="fa fa-upload mr-1"></i> New Cover Preview
                                    </p>
                                    <div class="rounded-2xl overflow-hidden bg-slate-50 border-2 border-dashed border-slate-300 relative"
                                         style="height:200px;">
                                        <div id="newPlaceholder"
                                             class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-slate-300">
                                            <i class="fa fa-cloud-upload" style="font-size:2.5rem;"></i>
                                            <p class="text-xs font-medium">Preview will appear here</p>
                                        </div>
                                        <img id="newPreview"
                                             src=""
                                             alt="New Cover"
                                             class="hidden h-full w-full object-cover" />
                                    </div>
                                </div>

                            </div>

                            <!-- File Name Display -->
                            <div id="fileInfo"
                                 class="hidden rounded-xl bg-blue-50 border border-blue-200 px-4 py-3 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                                    <i class="fa fa-file-image-o" style="color:#2563eb; font-size:0.85rem;"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-slate-500">Selected file:</p>
                                    <p class="text-sm font-semibold text-slate-800 truncate" id="fileName"></p>
                                </div>
                                <i class="fa fa-check-circle shrink-0" style="color:#16a34a;"></i>
                            </div>

                            <!-- Upload Button -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-upload mr-2" style="color:#2563eb;"></i>
                                    Select New Image <span class="text-red-500">*</span>
                                </label>
                                <label class="cursor-pointer block">
                                    <div class="w-full rounded-xl border-2 border-dashed border-slate-300
                                                hover:border-blue-400 hover:bg-blue-50 transition px-6 py-5
                                                flex flex-col items-center gap-2 text-center">
                                        <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center">
                                            <i class="fa fa-cloud-upload" style="color:#2563eb; font-size:1.2rem;"></i>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">
                                            Click to browse or drag & drop
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            JPG, JPEG, PNG, GIF — Max 2MB
                                        </p>
                                    </div>
                                    <input
                                        type="file"
                                        name="bookpic"
                                        accept=".jpg,.jpeg,.png,.gif"
                                        onchange="previewNew(this)"
                                        class="hidden"
                                        required
                                    />
                                </label>
                            </div>

                            <!-- Warning Notice -->
                            <div class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 flex items-start gap-3">
                                <div class="h-8 w-8 rounded-lg bg-amber-100 flex items-center justify-center shrink-0 mt-0.5">
                                    <i class="fa fa-exclamation-triangle" style="color:#f59e0b; font-size:0.8rem;"></i>
                                </div>
                                <p class="text-sm text-amber-700">
                                    <span class="font-semibold">Note:</span>
                                    The current cover image will be permanently deleted from the server once you upload a new one. This cannot be undone.
                                </p>
                            </div>

                            <!-- Buttons -->
                            <div class="border-t border-slate-100 pt-5 flex flex-col sm:flex-row gap-3">
                                <button
                                    type="submit"
                                    name="update"
                                    class="flex-1 rounded-xl bg-blue-600 text-white py-3 font-semibold text-sm shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-upload"></i> Upload New Cover
                                </button>
                                <a href="edit-book.php?bookid=<?php echo htmlentities($book->bookid); ?>"
                                   style="text-decoration:none;"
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