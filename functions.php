<?php
require_once('connection.php');
session_start();

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}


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
function setToken()
{
    $_SESSION['token'] = bin2hex(openssl_random_pseudo_bytes(16));
}

function checkToken($token)
{
    if (empty($_SESSION['token']) || ($_SESSION['token'] !== $token)){
      $_SESSION['err'] = '不正な操作です';
      redirectToPostedPage();
    }
}

function unsetError()
{
    $_SESSION['err'] = '';
}

function redirectToPostedPage()
{
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

function savePostedData($post)
{
    checkToken($post['token']);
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
    // var_dump($_SERVER);
    // exit;
    // →array(4) { ["scheme"]=> string(4) "http" ["host"]=> string(9) "localhost" ["port"]=> int(9999) ["path"]=> string(10) "/index.php" }
    return $urlArray['path'];
}