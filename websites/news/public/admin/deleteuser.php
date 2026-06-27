<?php 
session_start();
?>
<?php require 'header.php';?>

<?php

echo '<h2>Remove Users</h2>';

if (isset($_SESSION['loggedin'])) {
    $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

    $stmt = $pdo->prepare('SELECT * FROM users');
    $stmt->execute();
    
    echo '<table>';
    foreach ($stmt as $user) {
        echo '<tr>';
        echo '<td><p>' . $user['username'] . '</p></td>';

        echo '<td><a href="deleteuser.php?id=' . $user['username'] . '">Delete</a></td>';
        echo '</td>';
    }
    echo '</table>';
if (isset($user['username'])) {
    $stmt = $pdo->prepare('DELETE FROM users WHERE username = :username');
    $stmt->execute(['username' => $user['username']]);

    echo 'User deleted';
}
}
?>

<?php require 'footer.php';?>