<?php require_once "templates/header.php" ;
if (isset($_POST["email"]) && isset($_POST["password"])) {
    $isAllowed = loginUser($pdo, $_POST["email"], $_POST["password"]);

    if ($isAllowed) {
        header("Location: index.php");

    }
}
    ?>
<div class="container">
<?php if (isset($isAllowed) && !$isAllowed): ?>
        <div class="alert alert-danger">
            Email ou mot de passe incorrect
        </div>
<?php endif ?>
<form method="post" class="">
        <div class="form-floating mb-3"> <input type="email" class="form-control 
        <div class="form-floating mb-3"> <input type="password" class="form-control 
        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="submit">Se connecter
    </form>
</div>

<?php require_once "templates/footer.php" ?>