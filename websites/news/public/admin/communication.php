<?php 
session_start();
?>
<?php require 'header.php';?>
        
            <article>
                <h2>Contact Form Submission</h2>
                <?php

                if (isset($_SESSION['loggedin'])) {
                    $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');
                        
                    $stmt = $pdo->prepare('SELECT * FROM communication');
                    $stmt->execute();
                    
                    
                    foreach ($stmt as $contact) {
                        echo '.NAME :'. $contact['name']. '<br> ';
                        echo '.EMAIL :'. $contact['email']. '<br> ';
                        echo '.TELEPHONE :'. $contact['telephone']. ' <br>';
                        echo '.QUESTION :'. $contact['question']. ' <br>';
                        echo '<a href="reply.php">Reply</a><br>';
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

<?php require 'footer.php'; ?>
