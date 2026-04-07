<?php

class TaskModel
{
    private static function initSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['tasks'])) {
            $_SESSION['tasks'] = [
                ['id' => 1, 'title' => 'Setup Project PHP Murni', 'is_completed' => true],
                ['id' => 2, 'title' => 'Membuat Struktur MVC', 'is_completed' => false],
                ['id' => 3, 'title' => 'Belajar Routing Sederhana', 'is_completed' => false]
            ];
        }
    }

    public static function all()
    {
        self::initSession();
        return $_SESSION['tasks'];
    }

    public static function create($title)
    {
        self::initSession();

        $newTask = [
            'id' => count($_SESSION['tasks']) + 1,
            'title' => $title,
            'is_completed' => false
        ];

        $_SESSION['tasks'][] = $newTask;
        return $newTask;
    }

    public static function edit($id)
    {
        self::initSession();

        foreach ($_SESSION['tasks'] as &$task) {
            if ($task['id'] == $id) {
                $task['is_completed'] = true;
            }
        }
    }

    public static function drop($id)
    {
        self::initSession();

        foreach ($_SESSION['tasks'] as $key => $task) {
            if ($task['id'] == $id) {
                unset($_SESSION['tasks'][$key]);
            }
        }
    }
}
