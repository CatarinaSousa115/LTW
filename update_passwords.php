<?php
$db = new PDO("sqlite:./database/database.db");

$stmt = $db->query("SELECT id, password FROM User");
while ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Só atualiza se a password não parecer já um hash (começa com $2y$)
    if (strpos($user['password'], '$2y$') !== 0) {
        $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
        $update = $db->prepare("UPDATE User SET password = ? WHERE id = ?");
        $update->execute([$hashed, $user['id']]);
        echo "Password updated for user ID: {$user['id']}\n";
    }
}
echo "Update completed.\n";

// Script para atualizar passwords de users na BD SQLite convertendo-as em hash 
// Se forem adicionadas novas passwords ao populate é necessário correr este script novamente
// Comando para correr o script:
//                              php update_passwords.php