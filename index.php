<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
<?php 
    include 'conexao.php';

    try {
        $sql = "SELECT * FROM biblioteca ORDER BY ID DESC";
        $consulta = $conexao->query($sql);
        $livros = $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div>
        <div>
            <h2>📚Biblioteca</h2>
            <a href="cadastrar.php" class="btn btn-success">➕ Adicionar livro</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0"> <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Autor(a)</th>
                        <th>Data de lançamento</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($resultado && $resultado->num_rows > 0) {
                        while($linha = $resultado->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $linha['ID'] . "</td>";
                            echo "<td>" . $linha['Nome'] . "</td>";
                            echo "<td>" . $linha['Autor(a)'] . "</td>";
                            echo "<td>" . $linha['Data de lançamento'] . "</td>";
                        }
                    }
                    ?>
                </tbody>
                    
                </thead>
            </table>
                
            </div>

        </div>
    </div>

</body>
</html>