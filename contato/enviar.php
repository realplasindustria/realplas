<?php
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false,'message'=>'Método não permitido.']); exit; }
if (!empty($_POST['website'] ?? '')) { echo json_encode(['ok'=>true]); exit; }
function clean($v){ return trim(strip_tags((string)$v)); }
$nome=clean($_POST['nome']??''); $empresa=clean($_POST['empresa']??''); $telefone=clean($_POST['telefone']??''); $email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL); $assunto=clean($_POST['assunto']??''); $mensagem=clean($_POST['mensagem']??'');
if(!$nome||!$empresa||!$telefone||!$email||!$assunto||!$mensagem){ http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Preencha todos os campos obrigatórios.']); exit; }
$to='contato@realplasindustria.com.br';
$subject='Contato pelo site REALPLAS - '.$assunto;
$body="Nome: $nome\nEmpresa: $empresa\nTelefone/WhatsApp: $telefone\nE-mail: $email\nAssunto: $assunto\n\nMensagem:\n$mensagem\n";
$headers="From: site@realplasindustria.com.br\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok=@mail($to,$subject,$body,$headers);
if(!$ok){ http_response_code(500); echo json_encode(['ok'=>false,'message'=>'O servidor não conseguiu enviar o e-mail. Verifique a função mail() da hospedagem.']); exit; }
echo json_encode(['ok'=>true]);
?>