<?php
include("../config/db.php");
include("../includes/auth.php");

if (!isset($_GET['id'])){
    die("ID manquant");

}
$id = $_GET['id'];
$sql="DELETE FROM students WHERE id=$id";
if ($conn->query($sql)===TRUE){
    header("Location:index.php");
    exit();
}else{
    echo "Erreur:".$conn->error;
}
?>