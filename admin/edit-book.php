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
$bookname = $_POST['bookname'];
$category = $_POST['category'];
$author   = $_POST['author'];
$isbn     = $_POST['isbn'];
$price    = $_POST['price'];
$bookid   = intval($_GET['bookid']);
$bqty     = $_POST['bqty'];

$sql = "UPDATE tblbooks SET BookName=:bookname, CatId=:category, AuthorId=:author,
        BookPrice=:price, bookQty=:bqty WHERE id=:bookid";
$query = $dbh->prepare($sql);
$query->bindParam(':bookname', $bookname, PDO::PARAM_STR);
$query->bindParam(':category', $category, PDO::PARAM_STR);
$query->bindParam(':author',   $author,   PDO::PARAM_STR);
$query->bindParam(':price',    $price,    PDO::PARAM_STR);
$query->bindParam(':bookid',   $bookid,   PDO::PARAM_STR);
$query->bindParam(':bqty',     $bqty,     PDO::PARAM_STR);
$query->execute();
$success = "Book updated successfully! Redirecting...";
echo "<script>setTimeout(function(){ window.location.href='manage-books.php'; }, 2000);</script>";
}

// Fetch book details
$bookid = intval($_GET['bookid']);
$sql = "SELECT tblbooks.BookName, tblcategory.CategoryName, tblcategory.id AS cid,
               tblauthors.AuthorName, tblauthors.id AS athrid, tblbooks.ISBNNumber,
               tblbooks.BookPrice, tblbooks.id AS bookid, tblbooks.bookImage, tblbooks.bookQty
        FROM tblbooks
        JOIN tblcategory ON tblcategory.id = tblbooks.CatId
        JOIN tblauthors  ON tblauthors.id  = tblbooks.AuthorId
        WHERE tblbooks.id = :bookid";
$query = $dbh->prepare($sql);
$query->bindParam(':bookid', $bookid, PDO::PARAM_STR);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);

if(!$result) {
    header('location:manage-books.php');
    exit();
}

// Fetch all categories
$status  = 1;
$sqlCat  = "SELECT * FROM tblcategory WHERE Status=:status";
$qCat    = $dbh->prepare($sqlCat);
$qCat->bindParam(':status', $status, PDO::PARAM_STR);
$qCat->execute();
$categories = $qCat->fetchAll(PDO::FETCH_OBJ);

// Fetch all authors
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
    <meta name="description" content="LibraryHub - Edit Book" />
    <title>LibraryHub | Edit Book</title>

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
                    <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-700 px-4 py-1 text-sm font-medium mb-3">
                        <i class="fa fa-edit mr-2"></i> Book Management
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">Edit Book</h1>
                    <p class="mt-1 text-slate-500 text-sm">
                        Update details for <span class="font-semibold text-slate-700">"<?php echo htmlentities($result->BookName); ?>"</span>
                    </p>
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

            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Left Panel: Current Cover + Book ID Info -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Current Book Cover -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6">
                        <h3 class="font-semibold text-slate-700 text-sm uppercase tracking-wide mb-4">
                            <i class="fa fa-image mr-2" style="color:#2563eb;"></i> Book Cover
                        </h3>

                        <!-- Cover Image -->
                        <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 mb-4"
                             style="height:220px;">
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

                        <!-- Change Image Link -->
                        <a href="change-bookimg.php?bookid=<?php echo htmlentities($result->bookid); ?>"
                           style="text-decoration:none;"
                           class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-blue-300 bg-blue-50 text-blue-700 px-4 py-2.5 text-sm font-semibold hover:bg-blue-100 transition">
                            <i class="fa fa-upload"></i> Change Cover Image
                        </a>
                    </div>

                    <!-- Book Meta Info -->
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6 space-y-4">
                        <h3 class="font-semibold text-slate-700 text-sm uppercase tracking-wide">
                            Book Details
                        </h3>

                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">
                                <i class="fa fa-hashtag" style="color:#64748b; font-size:0.8rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Book ID</p>
                                <p class="text-sm font-semibold text-slate-800 font-mono">#<?php echo htmlentities($result->bookid); ?></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                <i class="fa fa-barcode" style="color:#2563eb; font-size:0.8rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">ISBN</p>
                                <p class="text-sm font-semibold text-slate-800 font-mono"><?php echo htmlentities($result->ISBNNumber); ?></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                                <i class="fa fa-cubes" style="color:#16a34a; font-size:0.8rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Current Stock</p>
                                <p class="text-sm font-semibold text-slate-800"><?php echo htmlentities($result->bookQty); ?> copies</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                                <i class="fa fa-inr" style="color:#f59e0b; font-size:0.8rem;"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Current Price</p>
                                <p class="text-sm font-semibold text-slate-800">&#8377;<?php echo htmlentities($result->BookPrice); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Warning Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-amber-500 to-orange-600 text-white p-6 shadow-xl">
                        <div class="inline-flex items-center justify-center h-11 w-11 rounded-xl bg-white/20 mb-4">
                            <i class="fa fa-exclamation-triangle" style="font-size:1.1rem;"></i>
                        </div>
                        <h4 class="font-bold text-base mb-2">Note</h4>
                        <ul class="space-y-2 text-sm text-amber-100">
                            <li class="flex items-start gap-2">
                                <i class="fa fa-info-circle mt-0.5 shrink-0"></i>
                                ISBN cannot be edited here
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa fa-info-circle mt-0.5 shrink-0"></i>
                                Use "Change Cover" to update the book image
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa fa-info-circle mt-0.5 shrink-0"></i>
                                Quantity changes affect availability immediately
                            </li>
                        </ul>
                    </div>

                </div>

                <!-- Right Panel: Edit Form -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 lg:p-10">

                        <div class="mb-7">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                                <i class="fa fa-edit" style="color:#f59e0b;"></i>
                                Update Book Information
                            </h3>
                            <p class="text-slate-500 text-sm mt-1">
                                Fields marked <span class="text-red-500 font-bold">*</span> are required.
                                ISBN is read-only.
                            </p>
                        </div>

                        <form role="form" method="post" class="space-y-5">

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
                                    value="<?php echo htmlentities($result->BookName); ?>"
                                    placeholder="Enter book title"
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
                                    <select name="category" required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition bg-white">
                                        <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo htmlentities($cat->id); ?>"
                                            <?php echo ($cat->id == $result->cid) ? 'selected' : ''; ?>>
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
                                    <select name="author" required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition bg-white">
                                        <?php foreach($authors as $auth): ?>
                                        <option value="<?php echo htmlentities($auth->id); ?>"
                                            <?php echo ($auth->id == $result->athrid) ? 'selected' : ''; ?>>
                                            <?php echo htmlentities($auth->AuthorName); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- ISBN (read-only) -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    <i class="fa fa-barcode mr-2" style="color:#94a3b8;"></i>
                                    ISBN Number
                                    <span class="ml-2 text-xs font-normal text-slate-400 bg-slate-100 rounded-full px-2 py-0.5">
                                        <i class="fa fa-lock mr-1"></i>Read only
                                    </span>
                                </label>
                                <input
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-400 font-mono cursor-not-allowed outline-none"
                                    type="text"
                                    name="isbn"
                                    value="<?php echo htmlentities($result->ISBNNumber); ?>"
                                    readonly
                                />
                                <p class="text-xs text-slate-400 mt-1.5">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    ISBN is unique and cannot be changed. Contact admin if correction needed.
                                </p>
                            </div>

                            <!-- Price + Quantity -->
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        <i class="fa fa-inr mr-2" style="color:#2563eb;"></i>
                                        Price (INR) <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-semibold">&#8377;</span>
                                        <input
                                            class="w-full rounded-xl border border-slate-300 pl-8 pr-4 py-3 text-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                                            type="text"
                                            name="price"
                                            value="<?php echo htmlentities($result->BookPrice); ?>"
                                            placeholder="0.00"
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
                                        value="<?php echo htmlentities($result->bookQty); ?>"
                                        min="1"
                                        placeholder="e.g. 5"
                                        required
                                    />
                                </div>
                            </div>

                            <!-- Divider + Buttons -->
                            <div class="border-t border-slate-100 pt-5 flex flex-col sm:flex-row gap-3">
                                <button
                                    type="submit"
                                    name="update"
                                    class="flex-1 rounded-xl bg-amber-500 text-white py-3 font-semibold text-sm shadow-lg shadow-amber-500/20 hover:bg-amber-600 transition flex items-center justify-center gap-2"
                                >
                                    <i class="fa fa-save"></i> Save Changes
                                </button>

                                <a href="change-bookimg.php?bookid=<?php echo htmlentities($result->bookid); ?>"
                                   style="text-decoration:none;"
                                   class="flex-1 rounded-xl border border-blue-300 bg-blue-50 text-blue-700 py-3 font-semibold text-sm hover:bg-blue-100 transition flex items-center justify-center gap-2">
                                    <i class="fa fa-upload"></i> Change Image
                                </a>

                                <a href="manage-books.php" style="text-decoration:none;"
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