<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="data_recieve.php" method="post">
        <label for="username">Username: </label>
        <input type="text" name="username">
        <br>
        <label for="password">Password: </label>
        <input type="password" name="password">
        <input type="radio" name="gender" value="male">
        <input type="radio" name="gender" value="female ">

        <br>
        <input type="submit" name="btnSubmit">
    </form>

    <hr>
    <!-- <?php
        $username = isset($_GET['username']) ? $_GET['username'] : "";
        $password = isset($_GET['password']) ? $_GET['password'] : "";

        echo "The username is $username and password is $password";
    ?> -->

    <!-- <?php
        $username = isset($_POST['username']) ? $_POST['username'] : "";
        $password = isset($_POST['password']) ? $_POST['password'] : "";

        echo "The username is $username and password is $password";
    ?> -->
    

</body>
</html>