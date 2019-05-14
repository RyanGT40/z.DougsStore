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

// setting up the web root and server root 
$thisFile = str_replace('\\', '/', __FILE__);

$webRoot  = str_replace(array($_SERVER['DOCUMENT_ROOT'], 'library/config.php'), '', $thisFile);
$srvRoot  = str_replace('library/config.php', '', $thisFile);

define('WEB_ROOT', $webRoot);
define('SRV_ROOT', $srvRoot);

// category and product image directories
define('CATEGORY_IMAGE_DIR', 'images/category/');
define('PRODUCT_IMAGE_DIR',  'images/product/');


//category image width 
define('MAX_CATEGORY_IMAGE_WIDTH', 75);
//product image width
define('LIMIT_PRODUCT_WIDTH',     true);
// maximum width for all product image
define('MAX_PRODUCT_IMAGE_WIDTH', 300);
// the width for product thumbnail
define('THUMBNAIL_WIDTH',         75);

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

function webroot(){
    
}


$filterArray = array("male" => "AND gender = 1", "female" => "AND gender = 0", "show all" => "");




//$shopConfig = getShopConfig();
?>