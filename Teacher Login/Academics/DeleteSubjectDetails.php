<?php

session_start();
if(isset($_SESSION['username']) != true)
{
    header("location: ../../index.php");
    exit;
}
include '../../config.php';

$id = $_GET['id2'];
$deletequery = "DELETE FROM subject_details WHERE `Subject Code` = ?";
$stmt = mysqli_prepare($conn, $deletequery);
mysqli_stmt_bind_param($stmt, "s", $id);
$query = mysqli_stmt_execute($stmt);
if($query){
    $_SESSION["DeletedSubDetails"] = true;
    header("location: SubjectDetails.php");
}
?>