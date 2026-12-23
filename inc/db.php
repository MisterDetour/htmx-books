<?php

// Initialize database connection
$db = new PDO('sqlite:' . __DIR__ . '/../db/books.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec('PRAGMA busy_timeout = 5000');
