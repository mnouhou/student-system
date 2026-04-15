<?php
include("../config/db.php");
include("../includes/auth.php");
include("../includes/functions.php");
include("../includes/header.php");


if (!isset($_GET['id'])) {
    die("ID manquant");
}

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Étudiant introuvable");
}

$student = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $grade = $_POST['grade'];

    $status = ($grade >= 10) ? "Admis" : "Échec";

    $updateSql = "UPDATE students
                  SET name='$name', email='$email', age='$age', grade='$grade', status='$status'
                  WHERE id=$id";

    if ($conn->query($updateSql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier un étudiant</title>
</head>
<body>

    <h2>Modifier un étudiant</h2>

    <form method="POST">
        Nom : <br>
        <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>

        Email : <br>
        <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>

        Age : <br>
        <input type="number" name="age" value="<?php echo $student['age']; ?>" required><br><br>

        Note : <br>
        <input type="number" step="0.01" name="grade" value="<?php echo $student['grade']; ?>" required><br><br>

        <button type="submit" name="update">Mettre à jour</button>
    </form>

    <br>
    <a href="index.php">Retour</a>

</body>
</html>