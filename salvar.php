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

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $rm = $_POST['rm'];
            $email = $_POST['email'];
            $senha = $_POST['senha'];

            // Upload do avatar
            $avatar = "";
            if (!empty($_FILES['avatar']['rm'])) {
                $avatar = "uploads/" . basename($_FILES['avatar']['rm']);
                move_uploaded_file($_FILES['avatar']['tmp_rm'], $avatar);
            }

            // Salvar no banco
            $sql = "INSERT INTO aluno (rm, nome, email, senha, sexo, avatar) 
            VALUES ('$rm', '$email', '$senha', '$avatar')";

            if (!mysqli_query($conn, $sql)) {
                echo "Erro ao salvar: " . mysqli_error($conn);
            }
        }

        $select = "SELECT * FROM aluno";
        $result = mysqli_query($conn, $select);
        while ($aluno = mysqli_fetch_assoc($result)) {
            $rm = $cadastro['rm'];
            $email = $cadastro['email'];
            $senha = $cadastro['senha'];
            $avatar = $cadastro['avatar'];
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