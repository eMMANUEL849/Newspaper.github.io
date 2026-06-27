<?php 
session_start();
?>
<?php require 'header.php';?>
        	
            <article>
            <?php
                if (isset($_POST['submit'])) {
                    if ($_POST['username'] === 'admin' && $_POST['password'] === 'letmein') {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $_POST['username'];
                    }
                }

                if (isset($_POST['logout'])) {
                        unset($_SESSION['loggedin']);
                }

                if (isset($_SESSION['loggedin'])) {
                    echo 'Welcome back. Please choose an option from the left';
                   echo' <form action="adduser.php" method="POST">
                     <input type="submit" name="Adduser" value="Adduser" />
                    </form>,
                    <form action="deleteuser.php" method="POST">
                     <input type="submit" name="Deleteuser" value="Deleteuser" />
                    </form>
                    <form action="index.php" method="POST">
                     <input type="submit" name="logout" value="Logout" />
                    </form>
                    ';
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
