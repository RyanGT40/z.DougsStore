<?php
    session_start();
    require_once 'library/config.php';

    $filter = null;


    function getCatThumbnail($filename){
        return "<img class=\"catImage\" src=\"images/category/$filename\" alt=\"category image\" />";
    }

    function getProductThumbnail($filename){
        return "<img class=\"prdctImage\" src=\"images/productThumb/$filename\" alt=\"product image\" />";
    }

    function getProductGallery($display, $image1, $image2, $image3){
        $gallery = "
             <table id=\"gallery\">
                	<tr>
                    	<td colspan=\"3\"><a href=\"images/product/$display\" rel=\"lightbox[gallery]\" ><img class=\"prdctImage\" src=\"images/product/thumbnail/$display\" alt=\"product image\" /></a></td>
                    </tr>
                	<tr>";

                    	if(!is_null($image1)){ $gallery .= "<td><a href=\"images/product/$image1\" rel=\"lightbox[gallery]\" ><img class=\"prdctImage\"  src=\"images/product/thumbnail/$image1\" alt=\"product image\" /> </a></td>";}
                        if(!is_null($image2)){ $gallery .= "<td><a href=\"images/product/$image2\" rel=\"lightbox[gallery]\" ><img class=\"prdctImage\" src=\"images/product/thumbnail/$image2\" alt=\"product image\" /></a></td>";}
                        if(!is_null($image3)){ $gallery .= "<td><a href=\"images/product/$image3\" rel=\"lightbox[gallery]\" ><img class=\"prdctImage\" src=\"images/product/thumbnail/$image3\" alt=\"product image\" /></a></td>";}

            $gallery .= "        </tr>
                </table>";


        return $gallery;
    }

    function getFilter(){
        global $filter;
        if(isset($filter)){
            return $filter;
        }else{
            return;
        }
        
    }

    if(isset($_GET['f']) && array_key_exists("$_GET[f]", $filterArray)){
        $filter = $filterArray[$_GET['f']];
    }

    if (isset($_GET['cID']) && is_numeric($_GET['cID'])){//if category selected, show products
        
        $category = $_GET['cID'];
         if ($category == 1) { // checks if set to view all (value 1)
             //displays all available products
             $query = "SELECT p.productID, p.categoryID, p.name, p.price, p.available, p.productThumbnail,   pi.gender FROM products AS p INNER JOIN productinfo AS pi ON p.productID = pi.productID WHERE available = 1 ". getFilter() ." ORDER BY productID;";
        }else {
            //displays all available products in category ID
             $query = "SELECT p.productID, p.categoryID, p.name, p.price, p.available, p.productThumbnail,   pi.gender FROM products AS p INNER JOIN productinfo AS pi ON p.productID = pi.productID WHERE categoryID = $category AND available = 1 ". getFilter() ." ORDER BY productID;";
          
             }
        $result = mysqli_query($database, $query);
        require_once 'includes/header.php';

        if (mysqli_num_rows($result) >= 1) {//if found, displays the
            include_once 'includes/sidebar.php';
            echo "<div id=\"mainContent\"> <ul class=\"products\">";
            while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                echo "<li><a href=\"http://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]?pID=$row[productID]\">".getProductThumbnail($row['productThumbnail'])." </a> <p class=\"prdctName\"><a href=\"http://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]?pID=$row[productID]\">$row[name]</a></p>  <p class=\"prdctPrice\"> $row[price]</p></li>";
            }
        }else{
            echo "<p>No procuts in this category</p>";
        }
        

        require_once 'includes/footer.php';
    }elseif(isset($_GET['pID']) && is_numeric($_GET['pID'])){
        $product = $_GET['pID'];

        $query = "SELECT products.productID, name, price, available, productThumbnail, categoryName, productinfo.description, species, weight, gender, colorORpattern, image1, image2, image3 FROM (category INNER JOIN products ON category.categoryID = products.categoryID) INNER JOIN productinfo ON products.productID = productinfo.productID WHERE products.productID = $product;";
        
        
        $result = mysqli_query($database, $query);
        require_once 'includes/header.php';
         echo "<div id=\"mainContent\">";
        if (mysqli_num_rows($result) == 1) {//if found, displays product
           $row = mysqli_fetch_assoc($result);
           $name = $row['name'];
           $price = $row['price'];
           $gender = $row['gender'];

           if ($gender == 0){
               $gender = "female";
           }else{
               $gender = "male";
           }
           
            echo getProductGallery($row["productThumbnail"], $row["image1"], $row["image2"], $row["image3"]);

            echo " <table id=\"specs\">
                        <tr>
                            <td class=\"feild\">Species:</td>
                            <td>$row[species]</td>
                        </tr>
                        <tr>
                            <td class=\"feild\">Weight:</td>
                            <td>$row[weight]</td>
                        </tr>
                        <tr>
                            <td class=\"feild\">color/pattern:</td>
                            <td>$row[colorORpattern]</td>
                        </tr>
                        <tr>
                            <td class=\"feild\">Gender:</td>
                            <td>$gender</td>
                        </tr>
                        <tr>
                            <td class=\"feild\">Price:</td>
                            <td>$$price</td>
                        </tr>

                   </table>";

            echo "<div id=\"description\" >$row[description]</div>";

            echo "<form id=\"buy\" method=\"POST\" action=\"paypal.php?action=process\">
                <input type=\"hidden\" value=\"$name\" name=\"name\" />
                <input type=\"hidden\" value=\"$price\" name=\"price\" />
                <input type=\"image\" src=\"images/btn_xpressCheckout.gif\" value=\"Purchase now ($$price)\" /></form> ";

        }else{
            echo"<p>Product does not exist</p>";
        }
        require_once 'includes/footer.php';
    }else{ //if no category selected, show categories
        
        $query = "SELECT categoryID, description, categoryName, categoryThumbnail FROM category ORDER BY categoryID;";
        $result = mysqli_query($database, $query);
        require_once 'includes/header.php';
        echo "<div id=\"mainContent2\"><ul class=\"categories\">";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<li>".getCatThumbnail($row['categoryThumbnail'])."<p class=\"catName\"><a href=\"http://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]?cID=$row[categoryID]\">$row[categoryName]</a></p> <p class=\"catDesc\"> $row[description]</p></li>";
        }
        echo "</ul>";

        require_once 'includes/footer.php';
        
    }
    
   

    


?>
