<?php 
session_start();
?>
<?php require 'header.php';?>

<?php
echo '<h2>Add User</h2>';
if (isset($_POST['submit'])) {
  $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

  $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');

  $stmt->execute([
      'username' => $_POST['username'],
      'password' => $_POST['password'],
  ]);

}
?>

<form action="adduser.php" method="POST">
  <label for="name">Enter your name</label>
  <input id="username" type="text" name="username" />
  
  <label for="password">Enter your password</label>
  <input id="password" type="password" name="password" />
  
  <input type="submit" name="submit" value="Submit" />
</form>

<?php require 'footer.php';?>