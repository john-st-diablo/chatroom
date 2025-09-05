<?php



// adding new friend - - store current friend list as variable and then concatenate new friend ID and update entry





// return friend list

require_once "../includes/dbh.inc.php";
require_once "acct.php";
$query = "SELECT friends FROM users WHERE id =" . $_SESSION["userID"] . ";";
$stmt = $pdo->prepare($query);
$stmt->execute();


while($row = $stmt->fetch(PDO::FETCH_ASSOC))
{
    // separate id list "2:34:4:6" to array [2, 34, 4, 6]
    $ids_array = explode($_SESSION["separator"], $row["friends"]);
    echo '<pre>'; print_r($ids_array); echo '</pre>';
    

    // get usernames for friendIDs
    for ($num=0; $num < sizeof($ids_array); $num++){
        $fquery = "SELECT username FROM users WHERE id = " . $ids_array[$num] .";";
        $flist = $pdo->prepare($fquery);
        $flist->execute();
        while ($rows = $flist->fetch(PDO::FETCH_ASSOC))
        {
            echo "\n";
            echo "\n" . $rows["username"] . "\n";
            
        }
    }
    
}