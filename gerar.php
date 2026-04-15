<?php
/**
 * Gerador de Currículos — gerar.php
 * Processamento e sanitização dos dados recebidos via POST
 *
 * Responsabilidades:
 *  - Receber e validar os dados do formulário
 *  - Sanitizar todas as entradas para evitar XSS
 *  - Organizar arrays de experiências e referências
 *  - Armazenar dados na sessão e redirecionar para cv.php
 *
 * Desenvolvido por Leonardo Estevão Alves — RA: 00250458-1
 */

session_start();

/* ----------------------------------------------------------------
   Bloqueia acesso direto (sem POST)
   ---------------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

/* ----------------------------------------------------------------
   Função auxiliar: sanitiza string simples
   ---------------------------------------------------------------- */
function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/* ----------------------------------------------------------------
   Função auxiliar: sanitiza array de strings
   ---------------------------------------------------------------- */
function sanitizeArray(array $arr): array
{
    return array_map('sanitize', $arr);
}

/* ----------------------------------------------------------------
   1. Dados Pessoais
   ---------------------------------------------------------------- */
$nome            = sanitize($_POST['nome']            ?? '');
$data_nascimento = sanitize($_POST['data_nascimento'] ?? '');
$idade           = sanitize($_POST['idade']           ?? '');
$email           = sanitize($_POST['email']           ?? '');
$telefone        = sanitize($_POST['telefone']        ?? '');

/* Formata data de nascimento para exibição (dd/mm/aaaa) */
$data_formatada = '';
if ($data_nascimento !== '') {
    $dt = DateTime::createFromFormat('Y-m-d', $data_nascimento);
    $data_formatada = $dt ? $dt->format('d/m/Y') : $data_nascimento;
}

/* Validação mínima: nome e e-mail são obrigatórios */
if ($nome === '' || $email === '') {
    $_SESSION['erro'] = 'Nome completo e e-mail são obrigatórios.';
    header('Location: index.php');
    exit;
}

/* ----------------------------------------------------------------
   2. Experiências Profissionais (arrays)
   ---------------------------------------------------------------- */
$exp_empresas   = sanitizeArray($_POST['exp_empresa']   ?? []);
$exp_cargos     = sanitizeArray($_POST['exp_cargo']     ?? []);
$exp_periodos   = sanitizeArray($_POST['exp_periodo']   ?? []);
$exp_descricoes = sanitizeArray($_POST['exp_descricao'] ?? []);

$experiencias = [];
$totalExp = count($exp_empresas);

for ($i = 0; $i < $totalExp; $i++) {
    /* Ignora blocos completamente vazios */
    if ($exp_empresas[$i] === '' && $exp_cargos[$i] === '') {
        continue;
    }

    $experiencias[] = [
        'empresa'   => $exp_empresas[$i],
        'cargo'     => $exp_cargos[$i],
        'periodo'   => $exp_periodos[$i]   ?? '',
        'descricao' => $exp_descricoes[$i] ?? '',
    ];
}

/* ----------------------------------------------------------------
   3. Referências Pessoais (arrays)
   ---------------------------------------------------------------- */
$ref_nomes    = sanitizeArray($_POST['ref_nome']    ?? []);
$ref_contatos = sanitizeArray($_POST['ref_contato'] ?? []);

$referencias = [];
$totalRef = count($ref_nomes);

for ($i = 0; $i < $totalRef; $i++) {
    if ($ref_nomes[$i] === '') {
        continue;
    }

    $referencias[] = [
        'nome'    => $ref_nomes[$i],
        'contato' => $ref_contatos[$i] ?? '',
    ];
}

/* ----------------------------------------------------------------
   4. Monta estrutura de dados do currículo e armazena na sessão
   ---------------------------------------------------------------- */
$_SESSION['curriculo'] = [
    'dados_pessoais' => [
        'nome'            => $nome,
        'data_nascimento' => $data_formatada,
        'idade'           => $idade,
        'email'           => $email,
        'telefone'        => $telefone,
    ],
    'experiencias' => $experiencias,
    'referencias'  => $referencias,
];

/* ----------------------------------------------------------------
   5. Redireciona para a visualização do currículo
   ---------------------------------------------------------------- */
header('Location: cv.php');
exit;
