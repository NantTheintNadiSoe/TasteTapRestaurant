<?php
function AddProduct($FID, $qty) {
    include('connect.php'); 
    $select = "SELECT * FROM food f, menutype mt 
    WHERE f.MenuID = mt.MenuID 
    AND f.FoodID = '$FID'";


    $query = mysqli_query($connect, $select);
    $count = mysqli_num_rows($query);
    
    if ($count > 0) {
        $data = mysqli_fetch_array($query);
        $MID = $data['MenuTypeName'];
        $fname = $data['FoodName'];
        $fimg = $data['FoodImage'];
        $price = $data['Price'];
        $discount = $data['Discount'];
        $rate = $data['Rating'];
        $ingredient = $data['Ingredient'];
        $calorie = $data['Calorie'];
        $des = $data['Description'];
        
  
        if (!isset($_SESSION['ShoppingCart_Function'])) {
            $_SESSION['ShoppingCart_Function'] = array();
        }

        $Index = IndexOf($FID);
        if ($Index == -1) {
            $size = count($_SESSION['ShoppingCart_Function']);
            $_SESSION['ShoppingCart_Function'][$size]['FoodID'] = $FID;
            $_SESSION['ShoppingCart_Function'][$size]['MenuTypeName'] = $MID;
            $_SESSION['ShoppingCart_Function'][$size]['FoodName'] = $fname;
            $_SESSION['ShoppingCart_Function'][$size]['FoodImage'] = $fimg;
            $_SESSION['ShoppingCart_Function'][$size]['Price'] = $price;
            $_SESSION['ShoppingCart_Function'][$size]['Discount'] = $discount;             
            $_SESSION['ShoppingCart_Function'][$size]['Rating'] = $rate;
            $_SESSION['ShoppingCart_Function'][$size]['Ingredient'] = $ingredient;
            $_SESSION['ShoppingCart_Function'][$size]['Calorie'] = $calorie;
            $_SESSION['ShoppingCart_Function'][$size]['Description'] = $des;
            $_SESSION['ShoppingCart_Function'][$size]['Quantity'] = $qty;
         } 
          else 
          {
             $_SESSION['ShoppingCart_Function'][$Index]['Quantity'] += $qty;
           }
    }
}

function RemoveProduct($FID)
    {
        $Index=IndexOf($FID);

        unset($_SESSION['ShoppingCart_Function'][$Index]);

        $_SESSION['ShoppingCart_Function']=array_values($_SESSION['ShoppingCart_Function']);

        echo "<script>window.location='ShoppingCart.php'</script>";
    }

    function GetDiscountRate()
{
    $isDiscountAvailable = true; // Change this based on your logic

    if ($isDiscountAvailable) {
        return 10; // 10% discount
    } else {
        return 0; // No discount
    }
}
   
   function CalculateTotalAmount()
{
    if (isset($_SESSION['ShoppingCart_Function'])) {
        $TotalAmount = 0;
        $size = count($_SESSION['ShoppingCart_Function']);

        for ($i = 0; $i < $size; $i++) {
            $qty = $_SESSION['ShoppingCart_Function'][$i]['Quantity'];
            $Price = $_SESSION['ShoppingCart_Function'][$i]['Price'];
            $discount = $_SESSION['ShoppingCart_Function'][$i]['Discount']; 
            $discountedPrice = $Price - ($Price * $discount / 100);
            $TotalAmount += ($qty * $discountedPrice);
        }

        return $TotalAmount;
    } else {
        return 0;
    }
}


    function CalculateTaxAmount()
    {
        if(isset($_SESSION['ShoppingCart_Function'])) 
        {
            $TotalAmount=0;

            $size=count($_SESSION['ShoppingCart_Function']);

            for ($i=0; $i < $size; $i++) 
            { 
                $qty=$_SESSION['ShoppingCart_Function'][$i]['Quantity'];
                $Price=$_SESSION['ShoppingCart_Function'][$i]['Price'];
                $TotalAmount += ($qty * $Price);
                $taxamount=$TotalAmount*0.05;
                
            }

            return $taxamount;
        }
        else
        {
            $taxamount=0;

            return $taxamount;
        }
    }

    function CalculateTotalQuantity()
    {
        if(isset($_SESSION['ShoppingCart_Function'])) 
        {
            $TotalAmount=0;

            $size=count($_SESSION['ShoppingCart_Function']);

            for ($i=0; $i < $size; $i++) 
            { 
                $Quantity=$_SESSION['ShoppingCart_Function'][$i]['Quantity'];                
                $TotalAmount += $Quantity;

                
            }

            return $TotalAmount;
        }
        else
        {
            $TotalAmount=0;

            return $TotalAmount;
        }
    }
    function IndexOf($FID)
    {
        if(!isset($_SESSION['ShoppingCart_Function'])) 
        {
            return -1;
        }
        if(isset($_SESSION['ShoppingCart_Function'])) 
        {
            $size=count($_SESSION['ShoppingCart_Function']);
            if ($size < 1) 
            {
                return -1;
            }
            else
            {
                for ($i=0; $i < $size; $i++) 
                { 
                    if($FID == $_SESSION['ShoppingCart_Function'][$i]['FoodID']) 
                    {
                        return $i;
                    }
                }
                return -1;
            }
        }
    }
?>