<?php
  if(1==1){
	echo "HI FROM _{Your name}_";
  } else {
  echo "HI FROM _{Someone else}_";
  }
?>

<html>
  <head>
  </head>
  <body>
    <h1>Blueberry Computers</h1>
    <h2>Sign up to receive a copy of our monthly newsletter</h2>
    <form action="signup.php" method="post">
       Name
       <input id="name" type="text" name="username" placeholder="Your full name" />
       <br><br>
       Email
       <input id="email" type="email" name="useremail" placeholder="Your email address" />
       &nbsp; 
       <input type="submit" class="button" value="Submit" />
    </form>
  </body>
</html>