<?php require 'header.php' ;?>
<article>
<?php
$pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

$stmt = $pdo->prepare('SELECT * FROM article WHERE id = :id');
$stmt->execute(['id' => $_GET['id']]);

$articles = $stmt->fetchAll();

foreach ($articles as $article) {
	echo '<h2>' . $article['title'] . '</h2>';
    echo '<p>' . $article['description'] . '</p>';
    echo '<p>' . $article['date'] .'</p>';
    echo '<p>' . $article['author'] . '</p>';
}


?>
            </article>
<?php require 'footer.php';?>