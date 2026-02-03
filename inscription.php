<?php
echo '<pre>';
print_r($_POST);
echo '</pre>';

// RAPHAEL BANQUETTI

$errors = [
    'nom' => '',
    'prenom' => '',
    'email' => '',
    'age' => '',
    'condition' => ''
];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? '';
    $condition = $_POST['condition'] ?? '';
    $button = $_POST['button'] ?? '';

    // VERIF nom
    if(empty($nom)) {
        $errors['nom'] = "<span style='color:red;'>Le nom est requis.</span>";
    }
    elseif(strlen($nom) - 1 < 2) {
        $errors['nom'] = "<span style='color:red;'>Le nom ne peut pas être inférieur à 2 caractères.</span>";
    }
    elseif(strlen($nom) - 1> 50) {
        $errors['nom'] = "<span style='color:red;'>Le nom ne peut pas être supérieur à 50 caractères.</span>";
    }

    // VERIF prenom
    if(empty($prenom)) {
        $errors['prenom'] = "<span style='color:red;'>Le prenom est requis.</span>";
    }
    elseif(strlen($prenom) - 1 < 2) {
        $errors['prenom'] = "<span style='color:red;'>Le prenom ne peut pas être inférieur à 2 caractères.</span>";
    }
    elseif(strlen($prenom) - 1 > 50) {
        $errors['prenom'] = "<span style='color:red;'>Le prenom ne peut pas être supérieur à 50 caractères.</span>";
    }

    // VERIF email
    if(empty($email)) {
        $errors['email'] = "<span style='color:red;'>L'email est requis.</span>";
    }
    elseif(filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['email'] = "<span style='color:green;'>L'email est correct</span>" ?? "<span style='color:red;'>L'email est incorrect.</span>";
    }

    // VERIF age
    if(empty($age)) {
        $errors['age'] = "<span style='color:red;'>L'âge est requis.</span>";
    }
    elseif($age < 16) {
        $errors['age'] = "<span style='color:red;'>Vous devez avoir au moins 16 ans pour vous inscrire.</span>";
    }

    // VERIF condition
    if($condition == '') {
        $errors['condition'] = "<span style='color:red;'>Vous devez vous accepter les conditions générales pour vous inscrire.</span>";
    }

    if($button == '' && $errors === "") {
        echo 'test';
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscritpion</title>

    <style>
    </style>
</head>

<body>
    <form action="" method="POST">
        <label for="nom">Votre nom</label>
        <input type="text" name="nom" id="nom" value="<?= $nom ?>">
        <?= $errors['nom'] ?>

        <label for="prenom">Votre prénom</label>
        <input type="text" name="prenom" id="prenom" value="<?= $prenom ?>">
        <?= $errors['prenom'] ?>

        <label for="email">Votre email</label>
        <input type="email" name="email" id="email" value="<?= $email ?>">
        <?= $errors['email'] ?>

        <label for="age">Votre âge</label>
        <input type="number" name="age" id="age" value="<?= $age ?>">ans
        <?= $errors['age'] ?>

        <input type="checkbox" name="condition" id="condition">J'accepte les conditions d'usages
        <?= $errors['condition'] ?>

        <button type="submit" name="button">S'inscrire</button>
    </form>
</body>
</html>