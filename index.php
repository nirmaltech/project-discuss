<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discuss Project</title>
    <?php include('./client/commonfiles.php') ?>
</head>
<body>
    <?php 
    session_start(); // make sure session is started
       include('./client/header.php');
       $isGuest = !isset($_SESSION['user']['username']) || empty($_SESSION['user']['username']);
 
       
if (isset($_GET['signup']) && $isGuest) {
    include('./client/signup.php');

} elseif (isset($_GET['login']) && $isGuest) {
    include('./client/login.php');

} elseif (isset($_GET['ask'])) {
    include('./client/ask.php');
}

else {
    // default page content here
}

     ?>
    
</body>
</html>