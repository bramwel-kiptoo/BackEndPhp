<!DOCTYPE html>
<html>
    <head>
        <title>Registration</title>
    </head>

    <body>
        <h2>Registration</h2>
        
        <form method="POST">
            <lable>Name:</label>
            <input type="text name="username">
            <br><br>

            <lable>Email:</label>
            <input type="text name="email">
            <br><br>

            <lable>Password:</label>
            <input type="text name="password">
            <br><br>

            <button type="submit">Register</button>

        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST"){
            $name = trim($_POST["username"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = trim($_POST["password"] ?? "");

            if(empty($name)){
                echo "Name is required";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
                echo "Invalid email address";
            } elseif(strlen($password) < 8){
                echo "Password must be at least 8 characters";
            
            } else {
                echo "Registration information is valid";
            }


        }
        ?>

    </body>
</html>

