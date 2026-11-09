<html>
<head></head>
<body>
<h1>Blueberry Computers</h1>
<h2>Success!!!</h2>

<?php 
    $sender=$_POST['username'];
    $email=$_POST['useremail'];
    echo '<p>Thanks for contacting us '.$sender.'.' ;
    echo '<br/>';
    echo 'We will send your newsletter to <strong>'.$email.'</strong>.</p>';
    echo '<br/>';
?>

</body>
</html>