<?php 
session_start();
?>
<?php require 'header.php';
 $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

?>

            <article>
                <h2>Add Article</h2>

                <?php

                if (isset($_SESSION['loggedin'])) {

                    if (isset($_POST['submit'])) {
                       
                        $stmt = $pdo->prepare('INSERT INTO article (title, description, categoryId, date, author) VALUES (:title, :description, :categoryId, :date, :author)');

                        $stmt->execute([
                            'title' => $_POST['title'],
                            'description' => $_POST['description'],
                            'categoryId' => $_POST['categoryId'],
                            'date' => (new DateTime())->format('Y-m-d H:i:s'),
                            'author' => $_POST['author']
                        ]);

                        echo 'Article added';
                    }
                    else {
                        ?>
                        <form action="addarticle.php" method="POST">
                            
                        <label>Category</label>
                            <select name="categoryId">
                            <?php
                        $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');
                        $stmt = $pdo->prepare('SELECT * FROM category');
                        $stmt->fetchAll();
                        $stmt->execute();
                        foreach ($stmt as $category) {
                            echo '<option value="' . $category['id'] . '">' . $category['name'] . '</option>';
                        }
                     ?>
                            </select>
                            <label>Article title:</label>
                            <input type="text" name="title" />
                            <input type="hidden" name="author" value="<?=$_SESSION['username'] ?>"/>
                            <label for="image">Upload Image:</label>
                            <input type="file" name="image" id="image" accept="image/*"><br>
                            <label>Article text:</label>
                            <textarea name="description"></textarea>
                            <input type="submit" value="Submit" name="submit" />
                        </form>
                        <?php
                    }
                }
                else {
                    ?>
                    <form action="index.php" method="POST">
                       <label>Username</label>                                              
                       <input type="text" name="username" /> 
                       <label>Password</label>
                       <input type="password" name="password" />
                       <input type="submit" name="submit" value="submit" />
                    </form>
                    <?php   
                }
                ?>
            </article>
<?php require 'footer.php';?>