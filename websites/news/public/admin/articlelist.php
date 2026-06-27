<?php require 'header.php' ;?>
<article>
<?php
$pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

$stmt = $pdo->prepare('SELECT * FROM article WHERE categoryId = :id');
$stmt->execute(['id' => $_GET['id']]);

$articles = $stmt->fetchAll();

foreach ($articles as $article) {
	echo '<h2><a href="articlespage.php?id=' . $article['id'] . '">' . $article['title'] . '</a></h2>';
}

?>
            </article>
<?php require 'footer.php';?>