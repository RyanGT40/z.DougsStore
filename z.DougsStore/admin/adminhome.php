<?php
    session_start();
    $loggedin = $SESSION['loggedin'];
    include_once "library/config.php";
    if($loggedin == true){
        if(isset($_POST['submitted'])){
            include_once "includes/header.php";
            include_once "includes/footer.php";
        }else{
            include_once "includes/header.php";

           echo " <form action=\"admin.php\" method=\"POST\">
                <label>hey</label><input type=\"text\"  size=\"32\" value=\"hey\"/>

            </form>";

            include_once "includes/footer.php";
        }
    } else{
        include_once "includes/header.php";
        if(isset($_POST['submitted'])){
            $user = $_POST['username'];
            $pass = $_POST['password'];
            $query = "SELECT * from admin WHERE username = '$user' AND password = SHA1('$pass');";
            $result = mysqli_query($database, $query);
             if (mysqli_num_rows($result) == 1){
                 $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                 $_SESSION['loggedin'] = true;
                 $_SESSION['name'] = $row['username'];
                 $_SESSION['email'] = $row['email'];
                 echo $userPanel;
                 echo "<h3>successful</h3>";
                 echo "<p> please choose an option </p>
                        <ul>
                            <li><a href=\"\"></a></li>
                            <li><a href=\"\"></a></li>
                            <li><a href=\"".$webURL."signout.php\">Sign Out</a></li>
                        </ul>";
             }else{
                 echo "<h3>invalid log in attempt </h3>";
                 echo "<form action\"admin.php\" method=\"POST\">
                <label>user:</label> <input type=\"text\" name=\"username\" size=\"6\"/>
                <label>password:</label> <input type=\"password\" name=\"password\" size=\"6\" />
                <input name=\"submitted\" type=\"submit\" value=\"log in\" />
                </form>";
             }

        }else{
            echo "<h3>Please log in</h3>";
            echo "<form action\"admin.php\" method=\"POST\">
                <label>user:</label> <input type=\"text\" name=\"username\" size=\"6\"/>
                <label>password:</label> <input type=\"password\" name=\"password\" size=\"6\" />
                <input name=\"submitted\" type=\"submit\" value=\"log in\" />
                </form>";
        }

        include_once "includes/footer.php";
    }

?>
