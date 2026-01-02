<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form Validation</title>
    <style>
        *{
            /* background-color:#0f172a; */
             font-family: Arial, sans-serif;
        }

        .login-box{
            width: 350px;
            height:280px;
            margin:80px auto;
            background: #9ab0d3ff;
            padding:25px;
            border-radius:10px;
            text-align:center;
        }

        .login-box h2 {
            color: black;
            text-align: center;
            margin-bottom: 25px;
        }

         label {
            color: #cbd5f5;
            font-size: 14px;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="password"] {
            width: 70%;
            padding: 10px;
            margin-bottom: 18px;
            border: none;
            border-radius: 5px;
            background: #bed5f5ff;
            color: black;
            outline: none;
        }

        input[type="submit"] {
            width: 40%;
            padding: 10px;
            background: #5194f2ff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .result {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }

    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Form Validation</h2>

        <form action="" method="POST">
        <input type="text" name="username" placeholder="Enter The Username">
        <input type="password" name="password" placeholder="Enter The Password">
        <input type="submit" name="login" value="Login">
        </form>

        <p class="result">
              <?php 
                if(isset($_POST['login'])){
                    $username=$_POST['username'];
                    $password=$_POST['password'];

                     if($username=="" || $password==""){
                        echo "<span style='color:red;'>Username and Password are required</span>";
                     }elseif($username=="admin" && $password=="admin123"){
                         echo "<span style='color:blue;'>Login Successful ✅<span>";
                     }else {
                        echo "<span style='color:red;'>Invalid Username or Password</span>";
                     }

                }
              ?>
        </p>
    </div>
</body>
</html>