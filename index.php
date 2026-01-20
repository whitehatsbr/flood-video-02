<?php

session_start();

$token=md5(rand(0,9).rand(0,9).rand(0,9).rand(0,9));

$_SESSION['token']=$token;

?>
<form action="post.php" method="post">
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    <input type="text" name="login">
    <input type="password" name="password">
    <button type="submit">Login</button>
</form>