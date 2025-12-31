<!DOCTYPE HTML">

<html>

<head>
    <meta charset="UTF-8">
    <title>くすのき農園</title>
</head>

<body>
    <?php
    try {
        $staff_code = $_POST['code'];

        $dns = 'mysql:dbname=shop;host=localhost;charset=utf8';
        $user = 'root';
        $password = "";
        $dbh = new PDO($dns, $user, $password);
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = 'DELETE FROM mst_staff WHERE code=?';
        $stmt = $dbh->prepare($sql);
        $data[] = $staff_code;
        $stmt->execute($data);

        $dbh = null;

        // 修正後（デバッグ用）
    } catch (Exception $e) {
        print 'エラーが発生しました：' . $e->getMessage() . '<br/>';
        exit;
    }
    ?>

    削除しました。<br />
    </br>
    <a href="staff_list.php">戻る</a>

</body>

</html>