<?php
function escreverLog(string $status, string $mensagem): void
{

    $status_permitidos = ['ERROR', 'MESSAGE'];
    $tamanhoMaximoArquivoLog = 100000000;
    $caminhoArquivoLog = __DIR__ . "../../log/registro.log";

    if (filesize($caminhoArquivoLog) === $tamanhoMaximoArquivoLog) $caminhoArquivoLog = __DIR__ . "../../log/registro.log" . '_' . date('d/M/Y H:i');


    if (empty($status) || empty($mensagem)) die("Os parametros obrigatórios para gerar o log não foram adicionados!");


    if (!in_array($status, $status_permitidos)) die("O status informado não está dentro da lista de status permitidos!");


    if (!is_dir($caminhoArquivoLog)) die("O caminho é invalido!");


    $arquivoLog = fopen($caminhoArquivoLog, 'a') or die("Não foi possivel abrir o arquivo no caminho especificado!");

    fwrite($arquivoLog, "[$status] " . $mensagem . " " . date('d/M/Y H:i')) or die("Falha ao escrever a mensagem no arquivo especificado!");
}

function redirecionar(string $url)
{
    header("Location: {$url}");
    exit;
}

function sanitizar(string $input)
{
    return htmlspecialchars(strip_tags(trim($input)));
}
