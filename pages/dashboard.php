<?php
include("../includes/auth.php");
include("../config/db.php");
include("../includes/header.php");

$total = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];
$admis = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status='Admis'")->fetch_assoc()['total'];
$echec = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status='Echec'")->fetch_assoc()['total'];
$moyenne = $conn->query("SELECT AVG(grade) AS avg_grade FROM students")->fetch_assoc()['avg_grade'];
?>

<h2>Dashboard</h2>

<div style="display:flex; gap:20px; flex-wrap:wrap; margin-top:20px;">
    <div style="background:#fff; padding:20px; border:1px solid #ccc; width:220px;">
        <h3>Total étudiants</h3>
        <p><?php echo $total; ?></p>
    </div>

    <div style="background:#fff; padding:20px; border:1px solid #ccc; width:220px;">
        <h3>Admis</h3>
        <p><?php echo $admis; ?></p>
    </div>

    <div style="background:#fff; padding:20px; border:1px solid #ccc; width:220px;">
        <h3>Échec</h3>
        <p><?php echo $echec; ?></p>
    </div>

    <div style="background:#fff; padding:20px; border:1px solid #ccc; width:220px;">
        <h3>Moyenne générale</h3>
        <p><?php echo $moyenne ? number_format($moyenne, 2) : 0; ?></p>
    </div>
</div>

<br><br>
<a href="index.php">Voir la liste des étudiants</a>

<?php
include("../includes/footer.php");
?>