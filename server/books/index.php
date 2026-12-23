<?php

// Get the database connection
require __DIR__ . '/../../inc/db.php';

// Handle the form submission for adding a new book
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $category_id = $_POST['category_id'];
  $image = $_FILES['cover'];

  // Confirm required fields are present
  if ($title === '' || $category_id === '') {
    http_response_code(400);
    echo 'A title and category are required.';
    return;
  }

  // Confirm an image was uploaded successfully
  if ($image && $image['error'] === UPLOAD_ERR_OK) {
    // Determine the target file path for the uploaded image
    $targetDir = __DIR__ . '/../../images/';
    $extension = pathinfo($image['name'], PATHINFO_EXTENSION);
    $targetFile = $targetDir . strtolower(str_replace(' ', '-', $title)) . '.' . $extension;

    // Move the uploaded file to the target location
    if (!move_uploaded_file($image['tmp_name'], $targetFile)) {
      http_response_code(500);
      echo 'Failed to save the image.';
      return;
    }
  } else {
    // Handle error when no image was uploaded or upload failed
    http_response_code(400);
    echo 'An image upload is required.';
    return;
  }

  // Insert the new book into the database
  $insert_book = $db->prepare('INSERT INTO books (title, category_id, thumbnail) VALUES (:title, :category_id, :thumbnail)');

  $insert_book->execute([
    'title' => $title,
    'category_id' => $category_id,
    'thumbnail' => basename($targetFile)
  ]);

  // Fetch all books from the database
  $books = $db->query('SELECT books.title, books.thumbnail, categories.name AS category FROM books JOIN categories ON categories.id = books.category_id')->fetchAll(PDO::FETCH_ASSOC);

  // Display the list of books
  foreach ($books as $book) {
    echo '<li><img src="images/' . htmlspecialchars($book['thumbnail'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') . '" width="100">' . '</li>';
  }
}
