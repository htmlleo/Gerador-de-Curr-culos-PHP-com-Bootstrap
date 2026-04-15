<?php
/**
 * Gerador de Currículos — cv.php
 * Visualização e impressão do currículo gerado
 *
 * Responsabilidades:
 *  - Recuperar dados da sessão
 *  - Renderizar currículo formatado estilo profissional
 *  - Oferecer botão de impressão (window.print) e retorno ao formulário
 *
 * Desenvolvido por Leonardo Estevão Alves — RA: 00250458-1
 */

session_start();

/* Redireciona se não houver dados na sessão */
if (empty($_SESSION['curriculo'])) {
    header('Location: index.php');
    exit;
}

/* Extrai dados da sessão */
$curriculo      = $_SESSION['curriculo'];
$dados          = $curriculo['dados_pessoais'];
$experiencias   = $curriculo['experiencias'];
$referencias    = $curriculo['referencias'];

/* Obtém inicial do nome para avatar de referência */
function getInitial(string $name): string
{
    $name = trim($name);
    return $name !== '' ? mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8') : '?';
}

$pageTitle = 'Currículo — ' . htmlspecialchars($dados['nome']);
require_once 'includes/header.php';
?>

<div class="container">

    <!-- Cabeçalho da página (não impresso) -->
    <div class="page-heading no-print">
        <h2><i class="bi bi-file-earmark-person me-2 text-primary"></i>Currículo Gerado</h2>
        <p>Seu currículo está pronto. Utilize o botão abaixo para imprimir ou salvar como PDF.</p>
    </div>

    <!-- =========================================================
         BLOCO DO CURRÍCULO
         ========================================================= -->
    <div class="cv-wrapper">

        <!-- Cabeçalho do currículo -->
        <div class="cv-header-bar">
            <div class="cv-name"><?= $dados['nome'] ?></div>

            <div class="cv-contact-row">
                <?php if ($dados['email'] !== ''): ?>
                    <span class="cv-contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <?= $dados['email'] ?>
                    </span>
                <?php endif; ?>

                <?php if ($dados['telefone'] !== ''): ?>
                    <span class="cv-contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <?= $dados['telefone'] ?>
                    </span>
                <?php endif; ?>

                <?php if ($dados['data_nascimento'] !== ''): ?>
                    <span class="cv-contact-item">
                        <i class="bi bi-calendar3"></i>
                        <?= $dados['data_nascimento'] ?>
                        <?= $dados['idade'] !== '' ? '(' . $dados['idade'] . ' anos)' : '' ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Corpo do currículo -->
        <div class="cv-body">

            <!-- =====================================================
                 SEÇÃO: Experiências Profissionais
                 ===================================================== -->
            <?php if (!empty($experiencias)): ?>
                <div class="cv-section">
                    <div class="cv-section-title">
                        <i class="bi bi-briefcase-fill"></i>
                        Experiências Profissionais
                    </div>

                    <?php for ($i = 0; $i < count($experiencias); $i++):
                        $exp = $experiencias[$i];
                    ?>
                        <div class="cv-exp-item">
                            <div class="cv-exp-title"><?= $exp['cargo'] ?></div>
                            <div class="cv-exp-company">
                                <i class="bi bi-building me-1"></i><?= $exp['empresa'] ?>
                            </div>
                            <?php if ($exp['periodo'] !== ''): ?>
                                <div class="cv-exp-period">
                                    <i class="bi bi-clock"></i>
                                    <?= $exp['periodo'] ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($exp['descricao'] !== ''): ?>
                                <div class="cv-exp-desc"><?= nl2br($exp['descricao']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <!-- =====================================================
                 SEÇÃO: Referências Pessoais
                 ===================================================== -->
            <?php if (!empty($referencias)): ?>
                <div class="cv-section">
                    <div class="cv-section-title">
                        <i class="bi bi-people-fill"></i>
                        Referências Pessoais
                    </div>

                    <?php for ($i = 0; $i < count($referencias); $i++):
                        $ref = $referencias[$i];
                    ?>
                        <div class="cv-ref-item">
                            <div class="cv-ref-avatar"><?= getInitial($ref['nome']) ?></div>
                            <div>
                                <div class="cv-ref-name"><?= $ref['nome'] ?></div>
                                <?php if ($ref['contato'] !== ''): ?>
                                    <div class="cv-ref-contact">
                                        <i class="bi bi-telephone me-1"></i><?= $ref['contato'] ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <!-- Mensagem quando não há seções preenchidas -->
            <?php if (empty($experiencias) && empty($referencias)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-info-circle fs-4 d-block mb-2"></i>
                    Nenhuma experiência ou referência foi adicionada.
                </div>
            <?php endif; ?>

        </div><!-- /.cv-body -->

        <!-- Rodapé de ações (não impresso) -->
        <div class="cv-actions no-print">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Imprimir / Salvar PDF
            </button>
            <a href="index.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left-circle"></i> Editar Dados
            </a>
            <a href="index.php" class="btn btn-outline-danger">
                <i class="bi bi-trash3"></i> Novo Currículo
            </a>
        </div>

    </div><!-- /.cv-wrapper -->

</div><!-- /.container -->

<?php require_once 'includes/footer.php'; ?>
