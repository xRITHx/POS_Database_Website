<?php
if (isset($_GET["Controller_ID"])) {
    switch ($_GET["Controller_ID"]) {
        //Pages
        case "1":
            require_once("pages/Dashboard.php");
            break;
        case "2":
            require_once("pages/Sell.php");
            break;
        case "3":
            require_once("pages/Product.php");
            break;
        case "4":
            require_once("pages/People.php");
            break;
        case "5":
            require_once("pages/Purchases.php");
            break;
        case "6":
            require_once("pages/Pointofsale.php");
            break;
        case "7":
            require_once("pages/Sales.php");
            break;
        case "8":
            require_once("pages/Reports.php");
            break;
        case "9":
            require_once("pages/Sitting.php");
            break;

        // //Login
        // case "Signup":
        //     require_once("");
        //     break;
        // case "Signin":
        //     require_once("");
        //     break;
    }
}
