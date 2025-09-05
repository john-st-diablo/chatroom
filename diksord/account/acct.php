<?php

session_start();
$_SESSION["usernames"];
$_SESSION["userID"];
$_SESSION["separator"] = ":";
$_SESSION["reqsep"] = "-";


$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = filter_input(INPUT_POST,"email", FILTER_SANITIZE_EMAIL);
    $emails = filter_input(INPUT_POST,"email", FILTER_VALIDATE_EMAIL);

    if ($username != null && $email != null && $emails == true){

        signmeup($username, $password, $email);
    }
    else {
        logmein($username, $password);
    }
    
    if ($email != null && $emails == false)
    {
        header("Location: signup.php");
        echo "yikes";
    }

}


function repeat($stuff){
    if ($stuff == 1){
    echo "<h2>Email already in use</h2>";
    }
    else {echo "";}
}


function logmein($username, $password) {

    $usertrue = false;
    $passtrue = false;

    try {
        require_once "../includes/dbh.inc.php";
        $query = "SELECT username, password, id FROM users WHERE username = ? AND password = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$username, $password]);
    require_once "userinfo.php";
    
    $rows = 0;
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) 
    {
        {
           
            if ($row["username"] != null)
            {
                $rows++;
               
                if ($rows==1)
                {
                    $_SESSION["usernames"] = $row["username"];
                    $_SESSION["userID"] = $row["id"];
            
           
                    header("Location: ../index.php");
                }
                    
            }

                echo $rows;
            
        }
            
            $userid = $row["id"];
            $usersname = $row["username"];
           


        
        }
        
        if ($rows==0) { header ("Location: login.php");
    }
    } catch (\Throwable $th) {
        //throw $th;
    }

    
}
global $repeatmess;
global $letmein;

function signmeup($username, $password, $email) {
    
    
    $repeatmess = "";
    try {
        
        require_once "../includes/dbh.inc.php";
        if ($username != null && $email != null)

        echo "awesome";
        
        
        {
            $query = "SELECT username, email FROM users;";
            $stmt = $pdo->prepare($query);
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                if ($row["username"] == $username || $row["email"] == $email)
                {
                    $letmein++;   
                    echo "NOOOOO";
                    header("Location: signup.php");
                    
                    
                    break;
                }
                else {
                    $letmein = 0;   
                }
                
            }
            echo "awesome";

            if ($letmein == 0)
            {
                
                print $username . $password.$email;
                $queery = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($queery);    
                $stmt -> execute([$username, $password ,$email]);
            }
        }
        if ($letmein == 0)
        {
            echo "awesome";
        }

       
    } catch (\Throwable $th) {
        //throw $th;
    }
}

