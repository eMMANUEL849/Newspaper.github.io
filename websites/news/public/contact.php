
<?php require 'header.php' ;?>

<?php 
 $valid = false;

 if (isset($_POST['submit'])) {
    $pdo = new PDO('mysql:host=mysql;dbname=news;charset=utf8', 'student', 'student');

    $stmt = $pdo->prepare('INSERT INTO communication (name, telephone, email, question) VALUES (:name, :telephone, :email, :question)');

    $stmt->execute([
        'name' => $_POST['name'],
        'telephone' => $_POST['telephone'],
        'email' => $_POST['email'],
       'question' => $_POST['question'] ,
    ]);
     $valid = true;
     $nonempty = ['name', 'telephone', 'email', 'question'];
 
     foreach ($nonempty as $field) {
         if ($_POST[$field] == '') {
             $valid = false;
             echo '<p>Please enter your ' . $field . '.</p>';
         }
     }

    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $valid = false;
        echo '<p>You must enter a valid email address</p>';
    }

}
   ?>
    <h2>Welcome to Northampton News. All the local news and events.</h2>

<p>Email enquiries@northamptonnews.com</p>
<p>Telephone 01604 112 112</p>
            <article>

                Contact Us
                <form action="contact.php" method="POST"> 
                    <label for="name">Name:</label> 
                    <input type="text" name="name" value="<?php if (isset($_POST['name'])) echo $_POST['name']; ?>"/>
                    <label for="telephone">Telephone:</label> 
                    <input type="text" name="telephone" value="<?php if (isset($_POST['telephone'])) echo $_POST['telephone']; ?>"/>
                    <label for="email">Email address</label>
                    <input type="text" name="email" value="<?php if (isset($_POST['email'])) echo $_POST['email']; ?>"/>
                    <label for="question">Question:</label>
                    <textarea name="question" value="<?php if (isset($_POST['question'])) echo $_POST['question']; ?>" required></textarea>
                    <input type="submit" value="Submit" name="submit"/> 
                </form>

            </article>

           
<?php require 'footer.php' ;?>

