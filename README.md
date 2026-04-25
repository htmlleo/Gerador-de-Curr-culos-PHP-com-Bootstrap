# Gerador de Currículos

Sistema web para geração de currículos profissionais formatados, desenvolvido em PHP com suporte a campos dinâmicos via jQuery e layout responsivo com Bootstrap 5.

---

## Desenvolvedores

Leonardo Estevão Alves 
Registro Acadêmico: 00250458-1
Vinicius Correia De Andrade 
Registro Acadêmico: 251953-1
---

## Objetivo

Permitir que o usuário preencha seus dados pessoais, experiências profissionais e referências em um formulário intuitivo, gerando automaticamente um currículo formatado, pronto para impressão ou exportação em PDF.

---

## Estrutura do Projeto

```
curriculum_generator/
├── index.php               → Formulário principal de preenchimento
├── gerar.php               → Processamento e sanitização dos dados (POST)
├── cv.php                  → Visualização do currículo gerado
├── assets/
│   ├── css/
│   │   └── style.css       → Estilos customizados (variáveis CSS, layout, impressão)
│   └── js/
│       └── script.js       → jQuery: campos dinâmicos, validação, remoção de blocos
├── includes/
│   ├── header.php          → Cabeçalho HTML reutilizável (Bootstrap, fontes, CSS)
│   └── footer.php          → Rodapé HTML reutilizável (jQuery, Bootstrap JS)
└── README.md               → Documentação do projeto
```

---

## Tecnologias Utilizadas

| Tecnologia        | Versão   | Finalidade                              |
|-------------------|----------|-----------------------------------------|
| PHP               | 7.4+     | Back-end, processamento de formulários  |
| HTML5             | —        | Estrutura semântica das páginas         |
| CSS3              | —        | Estilos customizados e responsividade   |
| Bootstrap         | 5.3.2    | Layout responsivo e componentes visuais |
| Bootstrap Icons   | 1.11.3   | Ícones vetoriais                        |
| jQuery            | 3.7.1    | Manipulação dinâmica do DOM             |
| Google Fonts      | —        | Tipografia: Inter + Playfair Display    |

---

## Como Executar (XAMPP)

1. Copie a pasta `curriculum_generator` para o diretório `htdocs` do XAMPP:
   ```
   C:\xampp\htdocs\curriculum_generator\
   ```

2. Inicie o **Apache** pelo painel de controle do XAMPP.

3. Acesse no navegador:
   ```
   http://localhost/curriculum_generator/
   ```

4. Preencha o formulário, adicione experiências e referências, e clique em **Gerar Currículo**.

5. Na página do currículo, clique em **Imprimir / Salvar PDF** para exportar.

---

## Funcionalidades

### Formulário Principal (`index.php`)
- Campos de dados pessoais: nome, data de nascimento, idade, e-mail e telefone.
- Seção de experiências profissionais com campos dinâmicos (empresa, cargo, período, descrição).
- Seção de referências pessoais com campos dinâmicos (nome e contato).
- Botões para adicionar e remover blocos dinamicamente.
- Validação de campos obrigatórios no lado cliente (jQuery).

### Processamento (`gerar.php`)
- Recebe dados via `$_POST` com método `POST`.
- Sanitiza todas as entradas com `htmlspecialchars` para prevenir XSS.
- Trata arrays de experiências e referências com segurança (`?? []`).
- Formata a data de nascimento para o padrão `dd/mm/aaaa`.
- Armazena os dados organizados na sessão PHP (`$_SESSION`).
- Redireciona para `cv.php` após o processamento.

### Currículo (`cv.php`)
- Exibe os dados pessoais no cabeçalho estilizado.
- Lista experiências profissionais em loop `for`.
- Lista referências pessoais em loop `for` com avatar inicial.
- Botão de impressão via `window.print()`.
- Estilos de impressão dedicados (`@media print`) que ocultam elementos desnecessários.

---

## Segurança

- Todas as entradas do usuário são sanitizadas com `htmlspecialchars`.
- Acesso direto a `gerar.php` sem método `POST` é bloqueado com redirecionamento.
- Acesso direto a `cv.php` sem dados na sessão é bloqueado com redirecionamento.
- Arrays PHP tratados com operador `?? []` para evitar erros de índice indefinido.

---

## Requisitos do Servidor

- PHP 7.4 ou superior (com extensão `session` habilitada)
- Servidor Apache (XAMPP, WAMP, Laragon ou similar)
- Conexão com internet para carregar Bootstrap, jQuery e Google Fonts via CDN

---

*Projeto desenvolvido para fins acadêmicos com foco em qualidade de código, organização e boas práticas de engenharia de software.*
