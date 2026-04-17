<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_POST['add']))
{
$bookname=$_POST['bookname'];
$category=$_POST['category'];
$author=$_POST['author'];
$isbn=$_POST['isbn'];
$price=$_POST['price'];
$bookimg=$_FILES["bookpic"]["name"];
$bqty=$_POST['bqty'];
$extension = strtolower('.' . pathinfo($bookimg, PATHINFO_EXTENSION));
$allowed_extensions = array(".jpg",".jpeg",".png",".gif");
$imgnewname=md5($bookimg.time()).$extension;
if(!in_array($extension,$allowed_extensions))
{
$error = "Invalid format. Only JPG, JPEG, PNG or GIF allowed.";
}
else
{
move_uploaded_file($_FILES["bookpic"]["tmp_name"],"bookimg/".$imgnewname);
$sql="INSERT INTO tblbooks(BookName,CatId,AuthorId,ISBNNumber,BookPrice,bookImage,bookQty) VALUES(:bookname,:category,:author,:isbn,:price,:imgnewname,:bqty)";
$query = $dbh->prepare($sql);
$query->bindParam(':bookname',$bookname,PDO::PARAM_STR);
$query->bindParam(':category',$category,PDO::PARAM_STR);
$query->bindParam(':author',$author,PDO::PARAM_STR);
$query->bindParam(':isbn',$isbn,PDO::PARAM_STR);
$query->bindParam(':price',$price,PDO::PARAM_STR);
$query->bindParam(':imgnewname',$imgnewname,PDO::PARAM_STR);
$query->bindParam(':bqty',$bqty,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$success = "Book listed successfully! Redirecting...";
echo "<script>setTimeout(function(){ window.location.href='manage-books.php'; }, 2000);</script>";
}
else 
{
$error = "Something went wrong. Please try again.";
}
}
}

// Fetch categories
$status = 1;
$sqlCat = "SELECT * FROM tblcategory WHERE Status=:status";
$qCat   = $dbh->prepare($sqlCat);
$qCat->bindParam(':status', $status, PDO::PARAM_STR);
$qCat->execute();
$categories = $qCat->fetchAll(PDO::FETCH_OBJ);

// Fetch authors
$sqlAuth = "SELECT * FROM tblauthors";
$qAuth   = $dbh->prepare($sqlAuth);
$qAuth->execute();
$authors = $qAuth->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="LibraryHub - Add Book" />
    <title>LibraryHub | Add New Book</title>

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
        function checkisbnAvailability() {
            const val = $("#isbn").val().trim();
            if(val === '') return;
            $("#loaderIcon").show();
            $("#isbn-availability-status").html('');
            $.ajax({
                url: "check_availability.php",
                data: 'isbn=' + val,
                type: "POST",
                success: function(data) {
                    $("#isbn-availability-status").html(data);
                    $("#loaderIcon").hide();
                },
                error: function() { $("#loaderIcon").hide(); }
            });
        }

        // Image preview
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('imagePlaceholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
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
                    <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-plus-circle mr-2"></i> Book Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Add New Book</h1>
                    <p class="mt-1 text-slate-500 text-sm">Fill in the details below to add a book to the library catalog.</p>
                </div>
                <a href="manage-books.php" style="text-decoration:none;"
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-white text-slate-700 px-5 py-3 font-semibold text-sm hover:bg-slate-100 transition shadow-sm shrink-0">
                    <i class="fa fa-arrow-left"></i> Back to Books
                </a>
            </div>

            <!-- Success Alert -->
            <?php if(!empty($success)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-green-50 border border-green-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                    <i class="fa fa-check-circle" style="color:#16a34a;"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-700 text-sm">Success</p>
                    <p class="text-green-600 text-sm mt-0.5"><?php echo htmlentities($success); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Error Alert -->
            <?php if(!empty($error)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-red-50 border border-red-200 px-5 py-4 shadow-sm">
                <div class="h-9 w-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <i class="fa fa-times-circle" style="color:#e11d48;"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-700 text-sm">Error</p>
                    <p class="text-red-600 text-sm mt-0.5"><?php echo htmlentities($error); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- ✅ FORM WRAPS BOTH COLUMNS SO bookpic IS INCLUDED ON SUBMIT -->
            <form method="post" enctype="multipart/form-data">

                <!-- Main Form Grid -->
                <div class="grid lg:grid-cols-3 gap-6">

                    <!-- Left: Book Cover Upload -->
                    <div class="lg:col-span-1 space-y-5">

                        <!-- Cover Upload Card -->
                        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                            <h3 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                                <i class="fa fa-image mr-2" style="color:#2563eb;"></i> Book Cover
                            </h3>

                            <!-- Preview Area -->
                            <div class="relative rounded-2xl bg-slate-50 border-2 border-dashed border-slate-300 hover:border-blue-400 transition overflow-hidden"
                                 style="height:220px;">
                                <div id="imagePlaceholder" class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-slate-400">
                                    <i class="fa fa-cloud-upload" style="font-size:2.5rem; color:#cbd5e1;"></i>
                                    <p class="text-xs font-medium">Click below to upload</p>
                                    <p class="text-xs">JPG, PNG, GIF allowed</p>
                                </div>
                                <img id="imagePreview"
                                     src=""
                                     alt="Book Cover Preview"
                                     class="hidden absolute inset-0 h-full w-full object-cover rounded-2xl" />
                            </div>

                            <!-- File Input -->
                            <label class="mt-4 flex flex-col items-center gap-2 cursor-pointer">
                                <div class="w-full rounded-xl border border-slate-300 bg-slate-50 hover:bg-blue-50 hover:border-blue-400 transition px-4 py-3 text-center">
                                    <i class="fa fa-upload mr-2" style="color:#2563eb;"></i>
                                    <span class="text-sm font-semibold text-slate-700">Choose Image</span>
                                    <span class="text-red-500 ml-1">*</span>
                                </div>
                                <input
                                    type="file"
                                    name="bookpic"
                                    accept=".jpg,.jpeg,.png,.gif"
                                    onchange="previewImage(this)"
                                    class="hidden"
                                    required
                                />
                            </label>
                            <p class="text-xs text-slate-400 text-center mt-2">Max size: 2MB. Formats: JPG, PNG, GIF</p>
                        </div>

                        <!-- Tips Card -->
                        <div class="rounded-3xl bg-gradient-to-br from-slate-700 to-slate-900 text-white p-6 shadow-xl">
                            <div class="inline-flex items-center justify-center h-11 w-11 rounded-xl bg-white/15 mb-4">
                                <i class="fa fa-lightbulb-o" style="font-size:1.2rem;"></i>
                            </div>
                            <h4 class="font-bold text-base mb-2">Quick Tips</h4>
                            <ul class="space-y-2.5 text-sm text-slate-300">
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check-circle mt-0.5 shrink-0 text-slate-400"></i>
                                    ISBN must be unique across all books
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check-circle mt-0.5 shrink-0 text-slate-400"></i>
                                    Add authors/categories before adding books
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check-circle mt-0.5 shrink-0 text-slate-400"></i>
                                    Use a clear front-cover image
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa fa-check-circle mt-0.5 shrink-0 text-slate-400"></i>
                                    Set accurate quantity for stock tracking
                                </li>
                            </ul>
                        </div>

                    </div>

                    <!-- Right: Book Details Form -->
                    <div class="lg:col-span-2">
                        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                            <div class="mb-7">
                                <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                    <i class="fa fa-book" style="color:#2563eb;"></i> Book Information
                                </h3>
                                <p class="text-slate-500 text-sm mt-1">
                                    All fields marked <span class="text-red-500 font-bold">*</span> are required.
                                </p>
                            </div>

                            <div class="space-y-5">

                                <!-- Book Name -->
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="fa fa-book mr-2" style="color:#2563eb;"></i>
                                        Book Name <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                        type="text"
                                        name="bookname"
                                        placeholder="Enter book title"
                                        value="<?php echo isset($_POST['bookname']) ? htmlentities($_POST['bookname']) : ''; ?>"
                                        autocomplete="off"
                                        required
                                    />
                                </div>

                                <!-- Category + Author -->
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            <i class="fa fa-tags mr-2" style="color:#2563eb;"></i>
                                            Category <span class="text-red-500">*</span>
                                        </label>
                                        <select
                                            name="category"
                                            required
                                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition bg-white">
                                            <option value="">Select Category</option>
                                            <?php foreach($categories as $cat): ?>
                                            <option value="<?php echo htmlentities($cat->id); ?>"
                                                <?php echo (isset($_POST['category']) && $_POST['category'] == $cat->id) ? 'selected' : ''; ?>>
                                                <?php echo htmlentities($cat->CategoryName); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            <i class="fa fa-user mr-2" style="color:#2563eb;"></i>
                                            Author <span class="text-red-500">*</span>
                                        </label>
                                        <select
                                            name="author"
                                            required
                                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition bg-white">
                                            <option value="">Select Author</option>
                                            <?php foreach($authors as $auth): ?>
                                            <option value="<?php echo htmlentities($auth->id); ?>"
                                                <?php echo (isset($_POST['author']) && $_POST['author'] == $auth->id) ? 'selected' : ''; ?>>
                                                <?php echo htmlentities($auth->AuthorName); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- ISBN -->
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="fa fa-barcode mr-2" style="color:#2563eb;"></i>
                                        ISBN Number <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-10 text-sm font-mono outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                            type="text"
                                            name="isbn"
                                            id="isbn"
                                            placeholder="e.g. 978-3-16-148410-0"
                                            value="<?php echo isset($_POST['isbn']) ? htmlentities($_POST['isbn']) : ''; ?>"
                                            autocomplete="off"
                                            onblur="checkisbnAvailability()"
                                            required
                                        />
                                        <span id="loaderIcon" style="display:none;" class="absolute right-3 top-1/2 -translate-y-1/2">
                                            <i class="fa fa-spinner fa-spin" style="color:#2563eb;"></i>
                                        </span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        <span id="isbn-availability-status" class="text-xs"></span>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-1">
                                        <i class="fa fa-info-circle mr-1"></i>
                                        ISBN must be unique. System checks availability on blur.
                                    </p>
                                </div>

                                <!-- Price + Quantity -->
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            <i class="fa fa-inr mr-2" style="color:#2563eb;"></i>
                                            Price <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-semibold">&#8377;</span>
                                            <input
                                                class="w-full rounded-xl border border-slate-300 pl-8 pr-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                                type="text"
                                                name="price"
                                                placeholder="0.00"
                                                value="<?php echo isset($_POST['price']) ? htmlentities($_POST['price']) : ''; ?>"
                                                autocomplete="off"
                                                required
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            <i class="fa fa-cubes mr-2" style="color:#2563eb;"></i>
                                            Book Quantity <span class="text-red-500">*</span>
                                        </label>
                                        <input
                                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                            type="number"
                                            name="bqty"
                                            placeholder="e.g. 5"
                                            min="1"
                                            value="<?php echo isset($_POST['bqty']) ? htmlentities($_POST['bqty']) : ''; ?>"
                                            autocomplete="off"
                                            required
                                        />
                                    </div>
                                </div>

                                <!-- Divider -->
                                <div class="border-t border-slate-100 pt-4 flex flex-col sm:flex-row gap-3">

                                    <button
                                        type="submit"
                                        name="add"
                                        id="add"
                                        class="flex-1 rounded-xl bg-slate-800 text-white py-3 font-semibold text-sm shadow-lg shadow-slate-800/20 hover:bg-slate-900 transition flex items-center justify-center gap-2"
                                    >
                                        <i class="fa fa-plus-circle"></i> Add Book to Catalog
                                    </button>

                                    <a href="manage-books.php" style="text-decoration:none;"
                                       class="flex-1 rounded-xl border border-slate-300 bg-slate-50 text-slate-700 py-3 font-semibold text-sm hover:bg-slate-100 transition flex items-center justify-center gap-2">
                                        <i class="fa fa-times"></i> Cancel
                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>

                </div><!-- end grid -->

            </form><!-- ✅ form closes here after both columns -->

        </div>
    </main>

    <?php include('includes/footer.php'); ?>

</body>
</html>
<?php } ?>