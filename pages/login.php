<?php
session_start();
include("../config/db.php");

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Nom d'utilisateur ou mot de passe incorrect";
    }
}
?>

<h2>Connexion Admin</h2>

<?php if ($message != "") { ?>
    <p style="color:red;"><?php echo $message; ?></p>
<?php } ?>

<form method="POST">
    <label>Nom d'utilisateur :</label><br>
    <input type="text" name="username" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Se connecter</button>
</form>