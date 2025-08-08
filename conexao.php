<?php
// Configurações do banco de dados
define('HOST', '127.0.0.1');
define('USER', 'root');
define('SENHA', '');
define('DB', 'crudphp');

// Conexão com o banco
$conexao = mysqli_connect(HOST, USER, SENHA, DB);

// Verifica se a conexão falhou
if (!$conexao) {
    die('Erro ao conectar ao banco de dados: ' . mysqli_connect_error());
}

// Define charset para evitar problemas com acentos
mysqli_set_charset($conexao, "utf8");
