<?php
function getStatus($grade){
    if($grade>=10){
        return "Admis";

    }else {
        return "Echec";
    }
}
?>