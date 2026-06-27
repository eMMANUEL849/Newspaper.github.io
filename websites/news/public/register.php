<?php require 'header.php' ;?>
<h2>REGISTER</h2>
<form action="register.php" method="POST">
  <label for="name">Enter your username</label>
  <input id="name" type="text" name="name" />
  <label for="email">Enter your email</label>
  <input id="email" type="text" name="email" />
  <label for="phone_number">Enter your phone number</label>
  <input id="phone_number" type="text" name="phone_number" />
  <label for="password">Create your password</label>
  <input id="password" type="password" name="password" />
  <label for="re_password">re-enter your password</label>
  <input id="re_password" type="password" name="re_password" />
  <input type="submit" name="register" value="Register" />
</form></br>

<?php require 'footer.php';?>