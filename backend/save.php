<?php
try {
    // Conexão com postgress
    // Ajuste host, dbname, usuário e senha
    $db = new PDO("pgsql:host=localhost;dbname=meubanco", "meuusuario", "minhasenha");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id SERIAL PRIMARY KEY,
            username VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL
        );
    ");

    if (!isset($_POST['username'], $_POST['email'])) {
        die("Dados inválidos.");
    }

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    if ($username === "" || $email === "") {
        die("Preencha todos os campos.");
    }

    $stmt = $db->prepare("INSERT INTO users (username, email) VALUES (:username, :email)");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);

    if ($stmt->execute()) {
        echo "Usuário salvo com sucesso.";
    } else {
        echo "Erro ao salvar usuário.";
    }

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
