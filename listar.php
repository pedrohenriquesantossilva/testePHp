<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table border="1" width="100%">
        <tr>
            <th>avatar</th>
            <th>rm</th>
            <th>email</th>
            <th>Senha</th>
            <th colspan="2">Ações</th>
        </tr>
        <?php
        include 'conn.php';
        $select = "SELECT * FROM cadastro";
        $result = mysqli_query($conn, $select);
        while ($aluno = mysqli_fetch_assoc($result)) {
            $rm = $aluno['rm'];
            $email = $aluno['email'];
            $senha = $aluno['senha'];
            $avatar = $aluno['avatar'];
            echo "
            <tr>
                <td><img src='$avatar' width='50'></td>
                <td>$rm</td>
                <td>$email</td>
                <td>$senha</td>
                <td><a href='#'>Editar</a></td>
                <td><a href='#'>Excluir</a></td
            </tr>";
        }
        ?>
    </table>
</body>

</html>