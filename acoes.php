<?php
session_start();
require 'conexao.php';

//Criando usuario 
if (isset($_POST['create_user'])) {
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));

    //function hash para criptografar a senha
    $senha = isset($_POST['senha']) ? mysqli_real_escape_string($conexao, password_hash(trim($_POST['senha']), PASSWORD_DEFAULT)) : '';

    //inserindo os dados na tabela user
    $sql = "INSERT INTO user (nome, email, data_nascimento, senha) VALUES ('$nome', '$email', '$data_nascimento', '$senha')";

    //executando a query
    mysqli_query($conexao, $sql);

    if (mysqli_affected_rows($conexao) > 0) {
        $_SESSION['mensagem'] = "Usuário criado com sucesso!";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['mensagem'] = "Usuário não foi criado!";
        header("Location: index.php");
        exit;
    }
}


//Atualizando usuario
if (isset($_POST['update_user'])) {
    //Verifica se o ID do usuário foi enviado
    $user_id = mysqli_real_escape_string($conexao, $_POST['user_id']);

    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));
    $senha = mysqli_real_escape_string($conexao, trim($_POST['senha']));

    $sql = "UPDATE user SET nome = '$nome', email = '$email', data_nascimento = '$data_nascimento'";

    // Verifica se a senha foi informada e, se sim, adiciona ao SQL, além de criptografa-la
    if (!empty($senha)) {
        $sql .= ", senha='" . password_hash($senha, PASSWORD_DEFAULT) . "'";
    }

    $sql .= " WHERE id = '$user_id'";

    //executando a query
    mysqli_query($conexao, $sql);

    if (mysqli_affected_rows($conexao) > 0) {
        $_SESSION['mensagem'] = "Usuário atualizado com sucesso!";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['mensagem'] = "Usuário não foi atualizado!";
        header("Location: index.php");
        exit;
    }
}

//Deletando usuario
if (isset($_POST['delete_user'])) {

    $user_id = mysqli_real_escape_string($conexao, $_POST['delete_user']);

    $sql = "DELETE FROM user WHERE id = '$user_id'";

    //executando a query
    mysqli_query($conexao, $sql);

    if (mysqli_affected_rows($conexao) > 0) {
        $_SESSION['mensagem'] = "Usuário excluído com sucesso!";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['mensagem'] = "Usuário não foi excluído!";
        header("Location: index.php");
        exit;
    }
}