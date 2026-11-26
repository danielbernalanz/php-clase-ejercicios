<?php
     $clicks = isset($_POST['clicks']) ? $_POST['clicks'] : 0;
     isset($_POST['submit']) ? $clicks++ : $clicks = 0;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <form method="post" action="index.php">
        <p><?= $clicks ?></p>
        <input type="text" name="nombre">
        <input type="submit" name="submit">
        <input type="hidden" value="<?= $clicks ?>" name="clicks">
        <input type="hidden" value="<?= $nombres ?>" name="clicks">
    </form>
    
</body>
</html>