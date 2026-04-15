<?php
/**
 * Gerador de Currículos — index.php
 * Formulário principal de preenchimento de dados
 *
 * Desenvolvido por Leonardo Estevão Alves — RA: 00250458-1
 */

$pageTitle = 'Gerador de Currículos — Preencher Dados';
require_once 'includes/header.php';
?>

<div class="container">

    <!-- Cabeçalho da página -->
    <div class="page-heading">
        <h2><i class="bi bi-pencil-square me-2 text-primary"></i>Preencher Dados do Currículo</h2>
        <p>Preencha as informações abaixo para gerar seu currículo profissional formatado.</p>
    </div>

    <form id="form-curriculum" action="gerar.php" method="POST" novalidate>

        <!-- =====================================================
             SEÇÃO 1 — Dados Pessoais
             ===================================================== -->
        <div class="card-section">
            <div class="section-label">
                <i class="bi bi-person-circle"></i>
                Dados Pessoais
            </div>

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="nome" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        class="form-control"
                        placeholder="Ex: Leonardo Estevão Alves"
                        required
                        autocomplete="name"
                    >
                </div>

                <div class="col-md-4">
                    <label for="data_nascimento" class="form-label">Data de Nascimento <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="data_nascimento"
                        name="data_nascimento"
                        class="form-control"
                        required
                    >
                </div>

                <div class="col-md-2">
                    <label for="idade" class="form-label">Idade</label>
                    <input
                        type="number"
                        id="idade"
                        name="idade"
                        class="form-control"
                        placeholder="Ex: 25"
                        min="14"
                        max="100"
                    >
                </div>

                <div class="col-md-5">
                    <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="seuemail@exemplo.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="col-md-5">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input
                        type="tel"
                        id="telefone"
                        name="telefone"
                        class="form-control"
                        placeholder="(00) 00000-0000"
                        autocomplete="tel"
                    >
                </div>
            </div>
        </div>

        <!-- =====================================================
             SEÇÃO 2 — Experiências Profissionais
             ===================================================== -->
        <div class="card-section">
            <div class="section-label">
                <i class="bi bi-briefcase"></i>
                Experiências Profissionais
            </div>

            <div id="exp-container">
                <!-- Blocos adicionados dinamicamente via jQuery -->
            </div>

            <div class="text-start mt-2">
                <button type="button" id="btn-add-exp" class="btn btn-outline-primary">
                    <i class="bi bi-plus-circle"></i> Adicionar Experiência
                </button>
                <small class="text-muted ms-3">Adicione quantas experiências desejar.</small>
            </div>
        </div>

        <!-- =====================================================
             SEÇÃO 3 — Referências Pessoais
             ===================================================== -->
        <div class="card-section">
            <div class="section-label">
                <i class="bi bi-people"></i>
                Referências Pessoais
            </div>

            <div id="ref-container">
                <!-- Blocos adicionados dinamicamente via jQuery -->
            </div>

            <div class="text-start mt-2">
                <button type="button" id="btn-add-ref" class="btn btn-outline-primary">
                    <i class="bi bi-plus-circle"></i> Adicionar Referência
                </button>
                <small class="text-muted ms-3">Adicione quantas referências desejar.</small>
            </div>
        </div>

        <!-- =====================================================
             ÁREA DE ENVIO
             ===================================================== -->
        <div class="submit-area">
            <p>Revise os dados antes de gerar o currículo. Campos marcados com <span class="text-danger">*</span> são obrigatórios.</p>
            <button type="submit" class="btn btn-success-custom">
                <i class="bi bi-file-earmark-check"></i> Gerar Currículo
            </button>
        </div>

    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
