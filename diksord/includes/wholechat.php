<?php



if (!isset($_SESSION["mainchatlength"])){
    $_SESSION["mainchatlength"] = 1;
}
$_SESSION["mainchatlength"];
if ($_SESSION["mainchatlength"] < 1)
{
    $_SESSION["mainchatlength"] = 1;
}

//----------------------------------------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    if (isset($_POST["lesschats"]) ){$_SESSION["mainchatlength"]--;}
    else if (isset($_POST["morechats"])){$_SESSION["mainchatlength"]++;}
    
    
    header("Location: index.php");
    
}




function callchat($chatlength){
    
    
    try {
        require_once "dbh.inc.php";
        
        $query = "SELECT * FROM chat ORDER BY id DESC LIMIT " . ($chatlength * 10) . ";";
        $stmt = $pdo->prepare($query);  
        $stmt->execute();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "\n";
            if ($row["name"] == null)
            {
                $row["name"] ="Anon";
            }
            echo "
            <a href = 'account/tempaddpage.php'><div class='chatnames' onclick='eat(". $row["name"] .")'>" . $row["name"] . "  -</div></a> <div class='indchatcontainer'> <h2 class='chatsing'>". $row["texts"] . "</h2>\n
            <h3 class='chatsing'> - " . $row["time-stamp"] . "</h3></div>
            <hr style='size: 5px;'> 
            ";
        }
        
    } catch (\Throwable $th) {
        throw $th;
    }
    
    
}