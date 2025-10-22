<?php
require_once('functions.php');
$todo = getSelectedTodo($_GET['id']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>編集</title>
</head>
<body>
    <form action="store.php" method="post">
      <input type="hidden" name="id" value="<?= $_GET['id']; ?>">
      <input type="text" name="content" value="<?= $todo ?>">
      <input type="submit" value="更新">
    </form>
  <div>
    <a href="index.php">一覧へ戻る</a>
  </div>
</body>
</html>