<?php
// session_destroy();
// var_dump($_SESSION);
// die;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Task Tracker</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1,
        h2 {
            color: #333;
            text-align: center;
        }

        /* Style untuk Notifikasi */
        .alert {
            padding: 10px;
            background-color: #d1edfd;
            color: #0c5460;
            border: 1px solid #bee5eb;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
            animation: fadeOut 3s forwards;
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0.9;
            }
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 12px;
            font-weight: bold;
        }

        .done {
            background: #d4edda;
            color: #155724;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        form {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background-color: #6c5ce7;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #5b4cc4;
        }

        .actions a {
            text-decoration: none;
            font-size: 1.1rem;
            margin-left: 8px;
        }
    </style>
</head>

<body>

    <div class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <h1>Daftar Tugas 📝</h1>

        <ul>
            <?php foreach ($tasks as $task): ?>
                <li>
                    <span><strong><?php echo $task['title']; ?></strong></span>
                    <div>
                        <span class="status-badge <?php echo $task['is_completed'] ? 'done' : 'pending'; ?>">
                            <?php echo $task['is_completed'] ? 'Selesai' : 'Belum Selesai'; ?>
                        </span>
                        <a href="index.php?action=done&id=<?php echo $task['id']; ?>">✅</a>
                        <a href="index.php?action=delete&id=<?php echo $task['id']; ?>" style="color:red;">🗑️</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

        <h2>Tambah Tugas Baru ➕</h2>
        <form action="index.php?action=store" method="POST">
            <label for="title">Judul Tugas:</label>
            <input type="text" id="title" name="title" placeholder="Contoh: Belajar Middleware" required>
            <button type="submit">Tambah Tugas</button>
        </form>
    </div>

</body>

</html>