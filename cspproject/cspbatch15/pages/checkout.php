<?php
session_start();

// ✅ Correct include path (from /pages to /includes)
include '../includes/db.php';

// Check if connection was successful
if (!isset($conn)) {
    die("Database connection failed.");
}

// Fetch all books and their stock from products table
$stmt = $conn->query("SELECT name, stock FROM products");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Book Availability</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 40px;
        }
        .container {
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ccc;
        }
        table th {
            background-color: #f1f1f1;
        }
        .out-of-stock {
            color: red;
            font-weight: bold;
        }
        .in-stock {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Available Books</h2>
        <?php if (empty($books)) : ?>
            <p>No books found in the inventory.</p>
        <?php else : ?>
            <table>
                <thead>
                    <tr>
                        <th>Book Name</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book) : ?>
                        <tr>
                            <td><?= htmlspecialchars($book['name']) ?></td>
                            <td><?= (int)$book['stock'] ?></td>
                            <td class="<?= $book['stock'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                                <?= $book['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
