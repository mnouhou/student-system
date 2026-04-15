<?php
include("../config/db.php");
include("../includes/header.php");
include("../includes/auth.php");
// nombre d'étudiants par page
$limit = 5;

// page actuelle
$page = isset($_GET['page']) ?
 $_GET['page'] : 1;

// offset
$offset = ($page - 1) * $limit;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des étudiants</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 10px; text-align: center; }
        a { text-decoration: none; margin: 0 5px; }
    </style>
</head>
<body>

    <h2>Système de gestion des étudiants</h2>

    <a href="create.php">Ajouter un étudiant</a>

    <br><br>

    <form method="GET">
        <input type="text" name="search" placeholder="Rechercher par nom">
        <button type="submit">Rechercher</button>
    </form>

    <br>

    
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Age</th>
            <th>Note</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>

        <?php
        $search = "";

        if (isset($_GET['search']) && $_GET['search'] !=="") {
            $search = $_GET['search'];
            $sql = "SELECT * FROM students WHERE name LIKE '%$search%' LIMIT $limit OFFSET $offset";
        } else {
            $sql = "SELECT * FROM students
                    LIMIT $limit OFFSET $offset";
        }

        $result = $conn->query($sql);
        $total_result = $conn->query("SELECT COUNT(*) AS total FROM students");
        $total_rows = $total_result->fetch_assoc()['total'];
        $total_pages = ceil($total_rows / $limit);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['age']."</td>";
                echo "<td>".$row['grade']."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>
                        <a href='edit.php?id=".$row['id']."'>Modifier</a>
                        <a href='delete.php?id=".$row['id']."'>Supprimer</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Aucun étudiant trouvé</td></tr>";
        }
        ?>

    </table>
 <?php
      echo "<br>";

      if($page > 1){
        echo "<a href='index.php?page=".($page-1)."'>Précédent</a> ";
      }

     for($i = 1; $i <= $total_pages; $i++){
       echo "<a href='index.php?page=".$i."'>".$i."</a> ";
     }

     if($page < $total_pages){
      echo "<a href='index.php?page=".($page+1)."'>Suivant</a>";
     }
?>
    <form method="GET">
    <select name="status">
        <option value="">Tous</option>
        <option value="Admis">Admis</option>
        <option value="Echec">Echec</option>
    </select>
    <button type="submit">Filtrer</button>
</form>

<br>

</body>
</html>
<?php 
include("../includes/footer.php");
?>
