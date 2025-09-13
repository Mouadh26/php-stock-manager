<?php
function generateHash($text) {
    return password_hash($text, PASSWORD_DEFAULT);
}

// Exemple d'utilisation
$text = "111";
$hashed_text = generateHash($text);
echo "Texte original : $text <br>";
echo "Hash : $hashed_text";
?>
