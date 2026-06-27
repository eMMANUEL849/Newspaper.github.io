<?php 
session_start();
 require 'header.php' ;?>
<article>
<?php
$pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

$stmt = $pdo->prepare('SELECT * FROM article WHERE id = :id');
$stmt->execute(['id' => $_GET['id']]);

$articles = $stmt->fetchAll();


foreach ($articles as $article) {
	echo '<h2>' . $article['title'] . '</h2>';
    echo '<img src="images/banners/randombanner.php" alt="Image" style="width:500px;height:auto;"/>';
    echo '<p>' . $article['description'] . '</p>';
    echo '<p>' . $article['date'] . '</p>';
    echo '<p>'.$article['author'].'</p>';

    $articleCatgory = $article['id'];
}

$stmt = $pdo->prepare('SELECT * FROM comment WHERE article_id = :article_id' );
$stmt->execute(['article_id' => $articleCatgory]);

$comments = $stmt->fetchAll();
echo '<h2>Comment</h2>';
foreach ($comments as $comment) {
    echo '<p>' . $comment['name'] . ': ' .  $comment['comment'] . '</p>';
}
?>

<?php
if (isset($_POST['submit'])) {
    $stmt = $pdo->prepare('INSERT INTO comment (name, email, comment, article_id) VALUES (:name, :email, :comment, :article_id)');
    $stmt->execute([
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'comment' => $_POST['comment'],
        'article_id' => $_GET['id'],
    ]);
    echo '<p>Comment added successfully!</p>';
}

?>

<h2>Add Comment</h2>

<?php 

if (isset($_SESSION['user'])) {?>
<form action="articles.php?id=<?=$article['id']?>" method="POST"> 
                    <label for="name">name:</label> 
                    <input type="text" name="name"/>
                    <label for="email">Email address</label>
                    <input type="hidden" name="article_id"/>
                    <input type="text" name="email"/>
                    <label for="comment">Comment:</label>
                    <textarea name="comment"required></textarea>
                    <input type="submit" value="Submit" name="submit"/> 
</form>
    <?php
} else { ?>
    <p><a href="login.php">Login</a></p>
    <p><a href="register.php">Register</a></p>
<?php 
}


require 'footer.php';?>
