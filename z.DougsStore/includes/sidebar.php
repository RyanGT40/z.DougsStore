<div id="sidebar">
    <h3> Filter results </h3>
    <ul>
        <?php
            if(isset($category)){
                $filterURL = "http://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]?cID=".urlencode($category)."&";
            }else{
                $filterURL = "http://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]?";
            }
            
            foreach($filterArray as $k => $v){
              
                echo "<li><a href=\"$filterURL".htmlentities("f=".urlencode($k))."\">$k</a></li>";
            }
        ?>
    </ul>
</div>