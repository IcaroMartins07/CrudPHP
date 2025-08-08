<?php
session_start();

// Incluir arquivo de conexão com o banco de dados
require('conexao.php');
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crud PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <?php include('nav_bar.php'); ?>
    <div class="container mt-4">
        <?php include('mensagem.php') ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Lista de usuarios
                            <a href="usuario_create.php" class="btn btn-primary float-end">Adicionar usuario</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Data Nascimento</th>
                                    <th>Acoes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM user";
                                $user = mysqli_query($conexao, $sql);

                                if (mysqli_num_rows($user) > 0) {
                                    foreach ($user as $user) {
                                ?>
                                        <tr>
                                            <td><?= $user['id'] ?></td>
                                            <td><?= $user['nome'] ?></td>
                                            <td><?= $user['email'] ?></td>
                                            <td><?= date('d/m/Y', strtotime($user['data_nascimento'])) ?></td>
                                            <td>
                                                <a href="usuario_view.php?id=<?= $user['id'] ?>"
                                                    class="btn btn-secondary btn-sm"><span
                                                        class="bi bi-eye"></span>&nbsp;Visualizar</a>
                                                <a href="usuario_edit.php?id=<?= $user['id'] ?>"
                                                    class="btn btn-success btn-sm"><span
                                                        class="bi bi-pencil"></span>&nbsp;Editar</a>
                                                <form action="acoes.php" method="POST" class="d-inline">
                                                    <button type="submit"
                                                        onclick="return confirm('Tem certeza que deseja excluir')"
                                                        name="delete_user" value="<?= $user['id'] ?>"
                                                        class="btn btn-danger btn-sm"><span
                                                            class="bi bi-trash"></span>&nbsp;Excluir</button>
                                                </form>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5'><h5>Sem usuarios cadastrados</h5></td></tr>";
                                }
                                ?>
                            </tbody>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</body>

</html>