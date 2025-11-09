<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$formacoes = $_POST['formacao'] ?? []; 
$experiencias = $_POST['experiencia'] ?? [];
$habilidades = $_POST['habilidade'] ?? [];
function montar_html_curriculo($nome, $email, $telefone, $endereco, $formacoes, $experiencias, $habilidades)
{
    $html = '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Currículo</title>';
    $html .= '<link rel="stylesheet" href="style.css">';
    $html .= '<style>body{background:#fafafa;padding:20px;} .cv-container{max-width:800px;margin:auto;background:#fff;padding:20px;border-radius:8px;} h1{color:#1e8449;border-bottom:2px solid #27ae60;padding-bottom:6px;} h2{margin-top:18px;} ul{list-style:square;} </style>';
    $html .= '</head><body><div class="cv-container"><h1>' . htmlspecialchars($nome) . '</h1>';
    $html .= '<p><b>Email:</b> ' . htmlspecialchars($email) . '</p><p><b>Telefone:</b> ' . htmlspecialchars($telefone) . '</p><p><b>Endereço:</b> ' . htmlspecialchars($endereco) . '</p>';
    $html .= '<h2>Formação Acadêmica</h2><ul>';
    foreach ($formacoes as $f)
        if (trim($f) !== '')
            $html .= '<li>' . htmlspecialchars($f) . '</li>';
    $html .= '</ul><h2>Experiência Profissional</h2><ul>';
    foreach ($experiencias as $e)
        if (trim($e) !== '')
            $html .= '<li>' . htmlspecialchars($e) . '</li>';
    $html .= '</ul><h2>Habilidades</h2><ul>';
    foreach ($habilidades as $h)
        if (trim($h) !== '')
            $html .= '<li>' . htmlspecialchars($h) . '</li>';
    $html .= '</ul></div></body></html>';
    return $html;
}
$curriculo_html = montar_html_curriculo($nome, $email, $telefone, $endereco, $formacoes, $experiencias, $habilidades);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Currículo de <?php echo htmlspecialchars($nome); ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container"><?php echo $curriculo_html; ?>
        <form action="gerar_pdf.php" method="POST" style="text-align:center; margin-top:20px;">
            <input type="hidden" name="nome" value="<?php echo htmlspecialchars($nome); ?>"><input type="hidden"
                name="email" value="<?php echo htmlspecialchars($email); ?>"><input type="hidden" name="telefone"
                value="<?php echo htmlspecialchars($telefone); ?>"><input type="hidden" name="endereco"
                value="<?php echo htmlspecialchars($endereco); ?>">
            <?php foreach ($formacoes as $f)
                echo '<input type="hidden" name="formacao[]" value="' . htmlspecialchars($f) . '">'; ?>
            <?php foreach ($experiencias as $e)
                echo '<input type="hidden" name="experiencia[]" value="' . htmlspecialchars($e) . '">'; ?>
            <?php foreach ($habilidades as $h)
                echo '<input type="hidden" name="habilidade[]" value="' . htmlspecialchars($h) . '">'; ?>
            <button type="submit" name="modo" value="visual">Baixar PDF (Visual)</button>
            <button type="submit" name="modo" value="impressao">Baixar PDF (A4 Impressão)</button>
        </form>
    </div>
</body>

</html>