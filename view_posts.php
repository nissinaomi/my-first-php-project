<!DOCTYPE html>
<html>
<head>
    <title>Blog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<div class="row">
<div class="col-md-8 mx-auto">
<?php
include "db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
$limit = 2;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM posts
        WHERE title LIKE '%$search%'
        OR content LIKE '%$search%'
        LIMIT $offset, $limit";

$result = $conn->query($sql);
?>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-9">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search posts..."
               value="<?php echo htmlspecialchars($search); ?>">
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">
            Search
        </button>
    </div>
</form>
<?php
echo "<h2>All Posts</h2>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
      echo "<div class='card mb-3'>";
      echo "<div class='card-body'>";
      echo "<h3 class='card-title'>" . $row["title"] . "</h3>";
      echo "<p class='card-text'>" . $row["content"] . "</p>";
      echo "</div>";
      echo "</div>";
    }
} else {
    echo "No posts found.";
}
?>
<?php
$count_sql = "SELECT COUNT(*) AS total
              FROM posts
              WHERE title LIKE '%$search%'
              OR content LIKE '%$search%'";

$count_result = $conn->query($count_sql);
$count_row = $count_result->fetch_assoc();

$total_posts = $count_row['total'];

$total_pages = ceil($total_posts / $limit);

echo "<br><br>";

echo "<nav><ul class='pagination'>";

for ($i = 1; $i <= $total_pages; $i++) {
    echo "<li class='page-item'>
            <a class='page-link' href='?search=$search&page=$i'>$i</a>
          </li>";
}

echo "</ul></nav>";
?>
</div>
</div>
</body>
</html>