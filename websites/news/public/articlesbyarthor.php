<?php require 'header.php' ;?>
<article>
<?php
$pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

$pdo->prepare('SELECT * FROM article WHERE author = :author');
$stmt = $pdo->prepare('SELECT * FROM article WHERE author = :author');
$stmt->execute(['author' => $_GET['author']]);


$articles = $stmt->fetchAll();

foreach ($articles as $article) {
    echo '<hr />';
    echo '<h2>' . $article['title'] . '</h2>';
    echo '<em>' . $article['date'] . '</h2>';
    echo '<p>' . $article['author'] . '</p>';
    echo '<p>' . $article['description'] . '</p>';

}


?>
            </article>
<?php require 'footer.php';?>