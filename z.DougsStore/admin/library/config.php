<?php
//error settings
ini_set('display_errors', 'On');
error_reporting(E_ALL);



//time settings
date_default_timezone_set('America/New_York');

// database connection configuration
$dbHost = '';
$dbUser = 'doug';
$dbPass = 'geckos';
$dbName = 'dougstore';

//admin info
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$userPanel = "<table id=\"userpanel\"><tr><td>$name ||</td><td><a href=\"\">Sign out</a></td></tr></table>";

// setting up the web root and server root 
$thisFile = str_replace('\\', '/', __FILE__);

$webRoot  = str_replace(array($_SERVER['DOCUMENT_ROOT'], 'library/config.php'), '', $thisFile);
$srvRoot  = str_replace('library/config.php', '', $thisFile);
$webURL = $_SERVER['HTTP_HOST'].$webRoot;

define('WEB_ROOT', $webRoot);
define('SRV_ROOT', $srvRoot);
define('WEB_URL', $webURL);



if (isset($_POST)) {
        foreach ($_POST as $key => $value) {
            if(!is_array($_POST[$key])){
                $_POST[$key] =  trim(addslashes($value));
            }else{
                foreach ($_POST[$key] as $key2 => $value2){
                    $_POST[$key][$key2] =  trim(addslashes($value2));
                }
            }
        }
}

if (isset($_GET)) {
        foreach ($_GET as $key => $value) {

                  if(!is_array($_GET[$key])){
                $_GET[$key] = trim(addslashes($value));
            }else{
                foreach ($_GET[$key] as $key2 => $value2){
                    $_GET[$key][$key2] = trim(addslashes($value2));
                }
            }
        }
}	

$database = mysqli_connect($dbHost, $dbUser, $dbPass);// or die ('MySQL connect failed. ' . mysql_error());
mysqli_select_db($database, $dbName);// or die('Cannot select database. ' . mysql_error());

//require_once 'commonfunctions.php';




//$shopConfig = getShopConfig();
?>