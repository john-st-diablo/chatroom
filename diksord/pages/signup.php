<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../mycss/logsign.css">
    <title>Document</title>
</head>
<body>
    <div class="bodyody">
    <div class="userentry">
        <?php
            require_once "../account/acct.php";
            
            if ($letmein > 0 ){
                echo"nice try buydd";
            }
        
        ?>
        <form action="acct.php" method="post">
            <input required type="text" name="email" id="email" placeholder="Email...">
            <br>
            <input required type="text" name="username" id="username" placeholder="Choose a Username...">
            <br>
            <input required type="text" name="password" id="password" placeholder="Pick a Password...">
            <br>
            
            <button type="submit">Submit</button>

        </form>
    </div>
    </div>
    
</body>
</html>