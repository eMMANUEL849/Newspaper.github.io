<?php 
session_start();
require 'header.php' ;?>
<?php

if (isset($_POST['login'])) {
    echo '<a href="articles.php?id=4">Comment</a>';
    $_SESSION['user'] = true;

}

if (isset($_POST['register'])) {
  $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

  $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');

  $stmt->execute([
      'username' => $_POST['username'],
      'password' => $_POST['password'],
  ]);

}


?>


<form action="login.php" method="POST">
<label for="name">Enter your username</label>
  <input id="name" type="text" name="username" />
  
  <label for="password">Enter your password</label>
  <input id="password" type="password" name="password" />
  
  <input type="submit" name="login" value="Login" />
</form>


<form action="login.php" method="POST">
  <label for="username">Enter your username</label>
  <input id="name" type="text" name="username" />
  <label for="email">Enter your email</label>
  <input id="email" type="text" name="email" />
  <label for="phone_number">Enter your phone number</label>
  <input id="phone_number" type="text" name="phone_number" />
  <label for="password">Create your password</label>
  <input id="password" type="password" name="password" />
  <label for="re_password">re-enter your password</label>
  <input id="re_password" type="password" name="re_password" />
  <input type="submit" name="register" value="Register" />
</form>


<?php require 'footer.php';?>