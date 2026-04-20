<?php
require_once 'auth.php';

$auth = new SupabaseAuth();

// 🔐 CONFIGURE AQUI
$email = "sanluydy@hotmail.com";
$password = "SenhaForte123!";
$nome = "Emerson Luiz dos Santos Correa";

echo "=== CRIANDO USUÁRIO ===\n";

$signup = $auth->signup($email, $password, $nome);

print_r($signup);

echo "\n⚠️ Verifique seu e-mail e confirme a conta antes de continuar.\n";
echo "Pressione ENTER após confirmar...";
fgets(STDIN);

echo "\n=== FAZENDO LOGIN ===\n";

$login = $auth->login($email, $password);

print_r($login);

if (isset($login['data']['access_token'])) {
    echo "\n✅ ACCESS_TOKEN:\n";
    echo $login['data']['access_token'] . "\n";
} else {
    echo "\n❌ Falha no login.\n";
}
