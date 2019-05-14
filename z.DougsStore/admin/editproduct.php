<?php
session_start();
include_once "library/config.php";
$loggedin = $_SESSION['loggedin'];
if($loggedin == true){
    include_once "includes/header.php";
    echo $userPanel;
    include_once "includes/footer.php";
}else{
    echo "<p>hello</p>";

}

?>
