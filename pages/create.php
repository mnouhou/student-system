<?php
include("../config/db.php");
include("../includes/functions.php");
include("../includes/header.php");
include("../includes/auth.php");

$message = "";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $grade = $_POST['grade'];

    $status = getStatus($grade);

    $sql = "INSERT INTO students (name, email, age, grade, status)
            VALUES ('$name', '$email', '$age', '$grade', '$status')";

    if($conn->query($sql)){
        $message = "Étudiant ajouté avec succès";
    } else {
        $message = "Erreur lors de l'ajout";
    }
}
?>

<h2>Ajouter un étudiant</h2>

<?php
if($message != ""){
    echo "<p style='color:green;'>$message</p>";
}
?>

<form method="POST">
    <label>Nom :</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Age :</label><br>
    <input type="number" name="age" required><br><br>

    <label>Note :</label><br>
    <input type="number" step="0.01" name="grade" required><br><br>

    <button type="submit" name="submit">Ajouter</button>
</form>

<br>
<a href="index.php">Retour</a>

<?php
include("../includes/footer.php");
?>