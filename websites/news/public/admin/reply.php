
<?php require 'header.php' ;?>
            <article>
                <h2>Reply</h2>
                <?php

                if (isset($_SESSION['loggedin'])) {
                    if (isset($_POST['submit']))
                    {
                        $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');
                    $stmt = $pdo->prepare('INSERT INTO communication (respond) VALUES (:reply)');
                    $values = ["respond" => $_GET['respond']];
                    $stmt->execute($values);
                    echo '<a href="reply.php?id='. $contact['id'] .' ">Reply</a>';
                    
                    }
                }

                ?>
                
                <form action="reply.php" method="POST">
                           <label>Reply</label>                                              
                           <input type="text" name="reply" /> 
                           <input type="submit" name="submit" value="submit" />
                        </form>
                
            </article>
               

           
<?php require 'footer.php' ;?>s