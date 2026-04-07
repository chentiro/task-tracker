<?php
require_once 'models/TaskModel.php';

class TaskController
{
    // read (menampilkan halaman utama)
    public function index()
    {
        // meminta data ke model
        $tasks = TaskModel::all();

        // mengirim data ke view
        // var_dump($tasks);
        // die;
        require_once 'views/tasks.php';
    }

    // create (menyimpan tugas baru)
    public function store($request)
    {
        if (isset($request['title']) && strlen($request['title']) >= 5) {
            $title = htmlspecialchars($request['title']);

            // var_dump($title);
            // die;
            TaskModel::create($title);

            header("Location: index.php");
            exit();
        } else {
            echo "Error: Judul tugas minimal 5 karakter.";
        }
    }

    public function update($id)
    {
        if ($id) {
            TaskModel::edit($id);
        }
        $_SESSION['message'] = "Tugas telah selesai! ✅";
        header("Location: index.php");
        exit();
    }

    public function destroy($id)
    {
        if ($id) {
            TaskModel::drop($id);
        }

        $_SESSION['message'] = "Tugas berhasil dihapus! 🗑️";
        header("Location: index.php");
        exit();
    }
}
