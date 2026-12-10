<!doctype html">
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>会員登録</title>
</head>
<body>
  <?php
$nickname=$_POST['nickname'];
$password=$_POST['password'];
$email=$_POST['email'];
$address=$_POST['address'];
$nickname=htmlspecialchars($nickname);
$password=htmlspecialchars($password);
$email=htmlspecialchars($email);
$address=htmlspecialchars($address);
if($nickname=='')
{
print '会員名が入力されていません。<br>';
}
else
{
print 'ようこそ';
print $nickname;
print '様';
print '<br>';
}
if ($password == '')
{
    print 'パスワードが入力されていません。<br>';
}
else
{
    print 'パスワード：';
    print $password;
    print '<br>';
}
if($email=='')
{
print 'メールアドレスが入力されていません。<br>';
}
else {
print 'メールアドレス:';
print $email;
print '<br>';
}
if ($address == '')
{
    print '住所が入力されていません。<br>';
}
else
{
    print '住所：';
    print $address;
    print '<br>';
}
if ($nickname == '' || $password == '' || $email == '' || $address == '')
{
print'<form>';
print'<input type="button" onclick="history.back()" value="戻る">';
print'</form>';
}
else
{
print'<form method="post" action="member_add_done.php">';
print'<input name="nickname" type="hidden" value="'.$nickname.'">';
print '<input name="password" type="hidden" value="'.$password.'">';
print'<input name="email" type="hidden" value="'.$email.'">';
 print '<input name="address" type="hidden" value="'.$address.'">';
print'<input type="button" onclick="history.back()" value="戻る">';
print'<input type="submit" value="OK">';
print'</form>';
}
?>
</body>
</html>