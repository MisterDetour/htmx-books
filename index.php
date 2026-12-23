<?php
require __DIR__ . '/inc/db.php';
$categories = $db->query('SELECT id, name FROM categories ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$books = $db->query('SELECT title, thumbnail FROM books')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reading List</title>

  <link rel="stylesheet" href="styles.css">
  <script src="js/htmx.min.js" defer></script>
</head>

<body>
  <h1>My Reading List</h1>

  <form hx-post="/server/books" enctype="multipart/form-data" hx-target="#books">
    <input type="text" name="title" placeholder="Add a book" required>
    <select name="category_id" required>
      <?php foreach ($categories as $category) : ?>
        <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
      <?php endforeach; ?>
    </select>
    <input type="file" name="cover" accept="image/*" required>
    <button type="submit">Add</button>
  </form>


  <ul id="books" class="book-list">
    <?php if ($books) : ?>
      <?php foreach ($books as $book) : ?>
        <li>
          <img src="images/<?php echo htmlspecialchars($book['thumbnail'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8'); ?>" width="100">
        </li>
      <?php endforeach; ?>
    <?php else : ?>
      <li>No books yet.</li>
    <?php endif; ?>
  </ul>

</body>

</html>