<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="data_recieved_page.php" method="post">
        <label for="username">Username: </label>
        <input type="text" name="username">
        <br>
        <label for="password">Password: </label>
        <input type="password" name="password">
        <br>
        <label for="">Male:</label>
        <input type="radio" name="gender" value="Male">
        <label for="">Female:</label>
        <input type="radio" name="gender" value="Female">
        <br>
        <label for="">Pink:</label>
        <input type="checkbox" name="color[]" value="Pink">
        <label for="">Yellow:</label>
        <input type="checkbox" name="color[]" value="Yellow">
        <label for="">Purple:</label>
        <input type="checkbox" name="color[]" value="Purple">


        <br>
        <input type="submit" name="btnSubmit">
    </form>

    <hr>
    <!-- <?php

        $username = isset($_GET['username']) ? $_GET['username']: "";
        $password = isset($_GET['password']) ? $_GET['password']: "";

        echo "The username is $username and password is $password";
    ?> -->
    <!-- <?php

        $username = isset($_POST['username']) ? $_POST['username']: "";
        $password = isset($_POST['password']) ? $_POST['password']: "";

        echo "The username is $username and password is $password";
    ?> -->

    <!-- <?php

        $username = isset($_REQUEST['username']) ? $_REQUEST['username']: "";
        $password = isset($_REQUEST['password']) ? $_REQUEST['password']: "";

        echo "The username is $username and password is $password";
    ?> -->

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        if(isset($_REQUEST['btnSubmit'])){
            echo 'Welcome! '. $_REQUEST['username']. ' your password is'. $_REQUEST['password']. 'gender is'. $_REQUEST['gender'] . ' your chosen color is ';
            foreach($_REQUEST['color'] as $value) {
                echo $value.', ';
            }
        }
    
    ?>
</body>
</html>
