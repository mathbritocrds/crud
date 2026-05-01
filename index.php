<?php 
// IMPORTANTE: O arquivo config.php deve vir antes de tudo!
include 'config.php'; 

// Agora o $conn existe e a linha abaixo não dará erro
$result = mysqli_query($conn, "SELECT * FROM usuarios");
?>
<head>
    <meta charset="UTF-8">
    <title>CRUD PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> </head>
<body class="container mt-4">

    <div class="header-container d-flex justify-content-between align-items-center mb-4">
        <h2>Gestão de Usuários</h2>
        <a href="create.php" class="btn-novo"><span>+</span> Novo Usuário</a>
    </div>

    <div class="table-card">
        <table class="table custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><span class="badge-id">#<?= $row['id'] ?></span></td>
                    <td class="fw-bold"><?= $row['nome'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action edit">Editar</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-action delete"
                           onclick="return confirm('Deseja excluir?')">Excluir</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>