

<!DOCTYPE html>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mycss/fine.css">
    <title>Chatterbox</title>

   
</head>
<body>
    
    <div class="bodyody">

    
        
        <div class="topheader">
            <h1>Chatterbox</h1>
            <?php
            
            session_start();
                if (isset($_SESSION["usernames"]) && isset($_SESSION["userID"])){
                    echo "<h2 class='username'>" . $_SESSION["usernames"] . " #" . $_SESSION["userID"] . "</h2>";
                }
                else{echo "<h3><a href='pages/login.php'>Log In</a>/<a href='pages/signup.php'>Sign Up</a></h3>";}
                
            ?>
            
            
            <div class="chatselector">
            <h2>Eat it</h2>
            <?php
            if (isset($_SESSION["usernames"]) && isset($_SESSION["userID"]))
            {
                echo "<a href='account/friendscall.php'><h2 class='newroom'>Create New Chat</h2></a>";
            } else
            echo "<a href='account/login.php'><h2 class='newroom'>Create New Chat</h2></a>";
            
            require_once "chatstuff/accessrooms.php";
            // href="chatstuff/newchatpage.php"
            ?>
            </div>
        </div>

    <div class="themeat">
        <div class="wholechatsection">
            <div class="inputs">
                <form action="includes/chatbox.php" method="post">
                    <input type="text" name="texts" placeholder="Chat..."></form>
            </div>
            <div class="chats">
            
                <form  method='post'><button name='morechats' type='submit'>Show more chats</button></form>
                <form  method='post'><button value='no' name='lesschats' type='submit'>Show fewer...</button></form>
                 <?php
                 
                require_once 'includes/wholechat.php';
                if (!isset($_SESSION["mainchatlength"])){
                    $_SESSION["mainchatlength"] = 1;
                    
                }
                else {
                    echo $_SESSION["mainchatlength"];
                }
                
                callchat($_SESSION["mainchatlength"]);


                ?>
                
            </div>
           
            </div>

        </div>
        
    </div>
</body>
</html>