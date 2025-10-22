<?php
require_once('connection.php');

// function createData($post)
// {
//     createTodoData($post['content']);
//     // →string(12) "雨でした"
// }

function getTodoList()
{
    return getAllRecords();
}

function getSelectedTodo($id)
{
    return getTodoTextById($id);
}

function savePostedData($post)
{
    $path = getRefererPath();
    switch ($path) {
        case '/new.php':
            createTodoData($post['content']);
            break;
        case '/edit.php':
            updateTodoData($post);
            break;
        case '/index.php':
            deleteTodoData($post['id']);
            break;
        default:
            break;
    }
}
function getRefererPath()
{
    $urlArray = parse_url($_SERVER['HTTP_REFERER']);
    var_dump($_SERVER);
    exit;
    // →array(4) { ["scheme"]=> string(4) "http" ["host"]=> string(9) "localhost" ["port"]=> int(9999) ["path"]=> string(10) "/index.php" }
    return $urlArray['path'];
}