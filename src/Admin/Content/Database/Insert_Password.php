<?php
// $connection = mysqli_connect("localhost", "root", "", "db_pos_web", 3307);
require_once("Connection.php");

$meg = "";

if (isset($_POST["submit"])) {

    $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $Update_Set = "UPDATE users SET password_hash = ? WHERE id = 1";

    $stmt = mysqli_prepare($connection, $Update_Set);

    mysqli_stmt_bind_param($stmt, "s", $password_hash);

    if (mysqli_stmt_execute($stmt)) {
        $meg = "IS SEND";
    } else {
        $meg = "IS NOT SEND";
    }
}

if (isset($_POST["hash_submit"])) {

    $password_origin = $_POST["origin_password"];

    $Select_Password = "SELECT password_hash FROM users WHERE id = 1";

    $stmt = mysqli_prepare($connection, $Select_Password);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password_origin, $row["password_hash"])) {
        $meg = "Password Correct!";
    } else {
        $meg = "Password Incorrect!";
    }

    mysqli_stmt_close($stmt);
}

?>

<h1>Hash Password</h1>

<form method="post">
    <input type="password" name="password" autocomplete="new-password" required>
    <input type="submit" value="submit" name="submit">
</form>

<h1>Convert Hash Password</h1>
<!-- <input type="password" name="hash_password" autocomplete="new-password" required> -->

<form method="post">
    <input type="password" name="origin_password" autocomplete="new-password" required>
    <input type="submit" value="hash_submit" name="hash_submit">
</form>

<?php
echo $meg;
?>