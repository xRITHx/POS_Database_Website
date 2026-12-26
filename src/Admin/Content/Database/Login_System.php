<?php
require_once("Connection.php");
// ALTER TABLE users AUTO_INCREMENT = 1;
?>
<?php
if (isset($_POST["Login"])) {
    switch ($_POST["Login"]) {
        case "Signin":
            $Username = $_POST["Username"];
            $Password = $_POST["Password"];

            $Query = "SELECT id , username ,password_hash FROM users WHERE username = ?";
            $Statment = mysqli_prepare($connection, $Query);
            mysqli_stmt_bind_param($Statment, "s", $Username);
            mysqli_stmt_execute($Statment);
            $result = mysqli_stmt_get_result($Statment);
            $User_Data = mysqli_fetch_assoc($result);
            if ($User_Data && password_verify($Password, $User_Data["password_hash"])) {
                //Here Set Session
                $data = [
                    "Login" => "Successful",
                    "message" => "Login successful",
                ];
                echo json_encode($data);
            } else {
                $data = [
                    "Login" => "Unsuccessful",
                    "message" => "Login Unsuccessful",
                ];
                echo json_encode($data);
            }
            mysqli_close($connection);
            break;
        case "Signup":
            $Username = $_POST["Username"];
            $Password = password_hash($_POST["Password"], PASSWORD_DEFAULT);
            $Email = $_POST["Email"];
            $Query = "INSERT INTO users
                    (username, password_hash, email, role, note, status) 
                    VALUES (?,?,?,'Client','User',1)";
            $Statment = mysqli_prepare($connection, $Query);
            mysqli_stmt_bind_param($Statment, "sss", $Username, $Password, $Email);
            $execute = mysqli_stmt_execute($Statment);
            if ($execute) {
                $data = [
                    "Login" => "Successful",
                    "message" => "Login successful",
                ];
                echo json_encode($data);
            } else {
                $data = [
                    "Login" => "Unsuccessful",
                    "message" => "Login Unsuccessful",
                ];
                echo json_encode($data);
            }
            mysqli_close($connection);
            break;
    }
}
?>