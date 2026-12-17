<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>ＰＨＰ基礎</title>
</head>
<body>
<?php
$id=$_POST['id'];
$dbh=new PDO('sqlite:kadai.db');
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$dbh->exec('CREATE TABLE IF NOT EXISTS member(id INTEGER PRIMARY KEY,nickname TEXT,password TEXT,email TEXT,address TEXT)');
$sql='SELECT * FROM member WHERE id=?';
$stmt=$dbh->prepare($sql);
$data[]=$id;
$stmt->execute($data);

$found = false;
while(1)
{
    $rec=$stmt->fetch(PDO::FETCH_ASSOC);
    if($rec==false)
    {
    break;
    }
    $found = true;
    print $rec['id'];
    print '
    ';
    print $rec['nickname'];
    print '
    ';print $rec['password'];
    print '
    ';
    print $rec['email'];
    print '
    ';
    print $rec['address'];
    print '<br><br>';
    }

    if($found == false)
{
    print '該当する会員情報がありません。';
}

$dbh=null;
?>
<br/>
<a href="member_select.html">検索画面に戻る</a>
</body>
</html>