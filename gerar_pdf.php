<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$modo = $_POST['modo'] ?? 'impressao';
$nome = $_POST['nome'] ?? 'curriculo';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$formacoes = $_POST['formacao'] ?? [];
$experiencias = $_POST['experiencia'] ?? [];
$habilidades = $_POST['habilidade'] ?? [];

function montar_html_curriculo($modo, $nome, $email, $telefone, $endereco, $formacoes, $experiencias, $habilidades)
{
    $css_visual = 'body{font-family:Arial;background:#fafafa;padding:20px;} .cv-container{max-width:800px;margin:auto;background:#fff;padding:20px;border-radius:8px;} h1{color:#1e8449;border-bottom:2px solid #27ae60;padding-bottom:6px;} h2{margin-top:18px;} ul{list-style:square;}';
    $css_impressao = 'body{font-family:Arial;background:#fff;margin:0;padding:0;} .cv-container{width:100%;max-width:750px;margin:20px auto;padding:0 20px;} h1{color:#000;border-bottom:1px solid #000;padding-bottom:6px;} h2{margin-top:16px;color:#000;} ul{list-style:disc;margin-left:18px;} p,li{color:#000;}';
    $css = ($modo === 'visual') ? $css_visual : $css_impressao;

    $html = '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Currículo</title><style>' . $css . '</style></head><body><div class="cv-container">';
    $html .= '<h1>' . htmlspecialchars($nome) . '</h1><p><b>Email:</b> ' . htmlspecialchars($email) . '</p><p><b>Telefone:</b> ' . htmlspecialchars($telefone) . '</p><p><b>Endereço:</b> ' . htmlspecialchars($endereco) . '</p>';

    $html .= '<h2>Formação Acadêmica</h2><ul>';
    foreach (($formacoes ?? []) as $f)
        if (trim($f) !== '')
            $html .= '<li>' . htmlspecialchars($f) . '</li>';

    $html .= '</ul><h2>Experiência Profissional</h2><ul>';
    foreach (($experiencias ?? []) as $e)
        if (trim($e) !== '')
            $html .= '<li>' . htmlspecialchars($e) . '</li>';

    $html .= '</ul><h2>Habilidades</h2><ul>';
    foreach (($habilidades ?? []) as $h)
        if (trim($h) !== '')
            $html .= '<li>' . htmlspecialchars($h) . '</li>';

    $html .= '</ul></div></body></html>';

    return $html;
}

$html = montar_html_curriculo($modo, $nome, $email, $telefone, $endereco, $formacoes, $experiencias, $habilidades);
$filename = 'Curriculo_' . preg_replace('/[^A-Za-z0-9]/', '', $nome) . '.pdf';

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

ob_end_clean();
$dompdf->stream($filename, ["Attachment" => true]);
exit;
