<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>会員登録</title>
</head>
<body>
<?php
$nickname=$_POST['nickname'];
$password = $_POST['password'];
$email=$_POST['email'];
$address  = $_POST['address'];
$nickname= htmlspecialchars($nickname);
$password = htmlspecialchars($password);
$email= htmlspecialchars($email);
$address  = htmlspecialchars($address);

print '下記内容で登録しました。';
print '<br><br>';

print '氏名：';
print $nickname;
print '<br>';

print 'パスワード：';
print $password;
print '<br>';

print 'メールアドレス：';
print $email;
print '<br>';

print '住所：';
print $address;
print '<br>';

?>

</body>
</html>