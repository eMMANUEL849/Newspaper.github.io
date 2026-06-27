<?php require 'header.php' ;?>
            <article>
<?php
$pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

$stmt = $pdo->prepare('SELECT * FROM article WHERE categoryId = 1 ORDER by date desc');
$stmt->execute();

$articles = $stmt->fetchAll();

echo '<h2>Latest News</h2>';

foreach ($articles as $article) {
    echo '<hr />';
    echo '<h3>' . $article['title'] . '</h3>';
    echo '<em>' . $article['date'] . '</h2>';
    echo '<p>' . $article['description'] . '</p>';
    echo '<a href="articlesbyarthor.php?author=' . $article['author'] . '">' . $article['author'] . '</a>';
}


?>
            </article>

<?php require 'footer.php';?>
