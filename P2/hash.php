<?php

$senhaAdm = "1234";
$senhaUser = "senha123";
$senhaEmail = "Fatec2025SI";

$hashAdm = password_hash($senhaAdm, PASSWORD_DEFAULT);
$hashUser = password_hash($senhaUser, PASSWORD_DEFAULT);
$hashEmail = password_hash($senhaEmail, PASSWORD_DEFAULT);

echo "Senha adm com hash: $hashAdm <br>";
echo "Senha user com hash: $hashUser <br>";
echo "Senha email com hash: $hashEmail";


?>