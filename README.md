<p align="center">
  <img src="backend/public/assets/logo-rota-facil.png" alt="Logo Rota Fácil" width="180">
</p>

<h1 align="center">Rota Fácil</h1>

<p align="center">
  Seu transporte, seus clientes e suas contas em um só lugar.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white" alt="Vite 8">
  <img src="https://img.shields.io/badge/status-MVP-orange" alt="Status: MVP">
  <img src="https://img.shields.io/badge/licença-MIT-green" alt="Licença MIT">
</p>

> Projeto Final da disciplina **PEX0162 – Engenharia de Software** (Profa. Huliane Medeiros da Silva)
> Bacharelado Interdisciplinar em Tecnologia da Informação – UFERSA, Campus Pau dos Ferros.

## Sumário

1. [Objetivo do sistema](#1-objetivo-do-sistema)
2. [Descrição do problema](#2-descrição-do-problema)
3. [Principais funcionalidades](#3-principais-funcionalidades)
4. [Tecnologias utilizadas](#4-tecnologias-utilizadas)
5. [Estrutura do projeto](#5-estrutura-do-projeto)
6. [Arquitetura mínima](#6-arquitetura-mínima)
7. [Instruções de execução](#7-instruções-de-execução)
8. [Protótipo](#8-protótipo)
9. [Integrantes da equipe](#9-integrantes-da-equipe)
10. [Status atual do desenvolvimento](#10-status-atual-do-desenvolvimento)
11. [Licença](#licença)

---

## 1. Objetivo do sistema

O **Rota Fácil** é um sistema web para gerenciar **passagens e encomendas** de transporte intermunicipal feito por motoristas autônomos de vans e ônibus. O objetivo é reunir em um só lugar o cadastro de veículos, a programação de viagens, a venda de passagens com escolha de assento, o registro e o acompanhamento de encomendas, o controle de pagamentos (inclusive fiado) e os relatórios financeiros.

## 2. Descrição do problema

Motoristas que fazem transporte de passageiros e de encomendas entre cidades costumam controlar tudo de forma manual: caderno, planilhas e conversas de mensagens. Esse modelo gera problemas recorrentes:

- venda do mesmo assento para mais de uma pessoa;
- dificuldade de saber quanto já foi recebido e quanto ainda está **a receber**, principalmente nas vendas fiado;
- encomendas sem rastreio do que foi entregue, do que está em transporte e do que aguarda retirada;
- falta de comprovante para passageiros e remetentes;
- pouca visibilidade do faturamento por período.

O Rota Fácil centraliza essas informações, aplica regras de negócio (como conflito de horário do veículo e assento único por viagem) e gera os comprovantes e relatórios.

## 3. Principais funcionalidades

- **Autenticação**: cadastro, login e recuperação de senha por link (com limite de tentativas).
- **Painel inicial**: visão geral das viagens e do movimento.
- **Veículos**: cadastro de vans e ônibus com placa, modelo, capacidade e situação (disponível/indisponível).
- **Passageiros**: cadastro com nome, CPF, telefone e endereço, e controle de valores em aberto (fiado).
- **Viagens**: origem, destino, data/hora de saída, valor e capacidade, com os estados *agendada*, *em andamento*, *concluída* e *cancelada*. O sistema impede conflito de horário no mesmo veículo.
- **Passagens**: venda com escolha de assento (sem duplicar assento ativo na mesma viagem), cancelamento com motivo e comprovante.
- **Encomendas**: remetente, destinatário, descrição e valor, com acompanhamento de status (*cadastrada → em transporte → disponível para retirada → entregue*), histórico de movimentações e comprovante.
- **Pagamentos**: dinheiro, Pix, cartão ou fiado, com pagamento parcial e recebimento posterior.
- **Relatórios**: resumo por período, com valores recebidos e a receber, e exportação em CSV.
- **Perfil**: edição dos dados do motorista e foto.
- **PWA**: manifesto e service worker para instalar o sistema no celular.

## 4. Tecnologias utilizadas

| Camada | Tecnologias |
| --- | --- |
| Back-end | PHP 8.3+, Laravel 13 |
| Front-end | Blade (templates), HTML, CSS, JavaScript, Tailwind CSS 4, Vite 8 |
| Banco de dados | SQLite (padrão em desenvolvimento); MySQL 8.4 disponível via Laravel Sail |
| Testes | PHPUnit |
| Ambiente opcional | Docker (Laravel Sail) |
| Versionamento | Git e GitHub (fluxo `main` / `develop` / `feature/*`) |

## 5. Estrutura do projeto

```
RotaFacil/
├── Frontend/                  # Protótipo estático das telas (HTML + CSS)
│   ├── html/                  # Telas: login, cadastro, viagens, passagens, encomendas...
│   ├── css/
│   └── assets/
├── backend/                   # Código-fonte do MVP (aplicação Laravel)
│   ├── app/
│   │   ├── Http/Controllers/  # Regras de cada módulo (Auth, Viagem, Passagem, Encomenda...)
│   │   └── Models/            # Entidades (User, Veiculo, Passageiro, Viagem, Passagem...)
│   ├── database/
│   │   ├── migrations/        # Estrutura do banco de dados
│   │   └── seeders/           # Dados de demonstração
│   ├── public/                # CSS, imagens, manifest.json e service worker (sw.js)
│   ├── resources/
│   │   ├── css/ e js/         # Entradas do Vite/Tailwind
│   │   └── views/             # Telas em Blade (auth, viagens, passagens, encomendas...)
│   ├── routes/web.php        # Mapa de rotas da aplicação
│   └── tests/                 # Testes automatizados
├── LICENSE
└── README.md
```

## 6. Arquitetura mínima

O sistema segue o padrão **MVC** do Laravel, em uma aplicação monolítica com renderização no servidor.

### Fluxo básico de funcionamento

```mermaid
flowchart LR
    A[Navegador / PWA] -->|requisição HTTP| B[routes/web.php]
    B -->|middleware guest ou auth| C[Controller]
    C -->|valida dados e aplica regras| D[Model Eloquent]
    D <-->|consultas e transações| E[(Banco de dados)]
    C -->|dados| F[View Blade]
    F -->|HTML + CSS/JS| A
```

1. O motorista acessa uma rota; o *middleware* verifica se ele está autenticado (`auth`) ou visitante (`guest`).
2. O *controller* valida os dados, aplica as regras de negócio e usa transações (`DB::transaction`) nas operações que alteram mais de uma tabela.
3. Os *models* (Eloquent) leem e gravam no banco, sempre filtrando pelos dados do motorista logado.
4. A *view* Blade devolve a tela em HTML, estilizada com CSS/Tailwind.

### Responsabilidades dos principais componentes

| Componente | Responsabilidade |
| --- | --- |
| `routes/web.php` | Define as rotas e separa as áreas pública (login, cadastro, recuperação) e autenticada. |
| `AuthController` / `RecuperarAcessoController` | Cadastro, login, logout e redefinição de senha. |
| `DashboardController` | Reúne os dados da tela inicial. |
| `VeiculoController` | Cadastro e edição de veículos. |
| `PassageiroController` | Cadastro e edição de passageiros. |
| `ViagemController` | Criação, edição, cancelamento e conclusão de viagens; evita conflito de horário. |
| `PassagemController` | Venda, cancelamento, recebimento de pagamento e comprovante de passagens. |
| `EncomendaController` | Cadastro, atualização de status, pagamento e comprovante de encomendas. |
| `RelatorioController` | Consolidação por período e exportação em CSV. |
| `PerfilController` | Dados e foto do motorista. |
| `Models/*` | Representam as tabelas e seus relacionamentos. |
| `database/migrations` | Versionam a estrutura do banco. |
| `resources/views` | Interface do usuário em Blade. |

### Modelo de dados

Entidades principais: `users` (motoristas), `veiculos`, `passageiros`, `viagens`, `passagens`, `encomendas`, `movimentacoes_encomenda` e `pagamentos`. Cada motorista acessa apenas os próprios dados.

## 7. Instruções de execução

### Pré-requisitos

- PHP 8.3 ou superior
- [Composer](https://getcomposer.org/)
- Node.js e npm

### Passo a passo

```bash
# 1. Clone o repositório
git clone https://github.com/gabinaiare/RotaFacil.git
cd RotaFacil/backend

# 2. Instale e configure tudo (dependências, .env, chave, migrations e build)
composer setup

# 3. (Opcional) Popule o banco com dados de demonstração
php artisan db:seed

# 4. Inicie o servidor de desenvolvimento
composer run dev
```

Acesse **http://localhost:8000**.

### Acesso de demonstração

Disponível após rodar `php artisan db:seed`:

| Login | Senha |
| --- | --- |
| `miguel` | `12345678` |

### Testes

```bash
cd backend
composer test
```

## 8. Protótipo

- **Protótipo navegável:** [COLOCAR AQUI O LINK DO PROTÓTIPO](https://)
- **Protótipo em HTML/CSS:** pasta [`Frontend/html`](Frontend/html). Abra o `index.html` ou o `login.html` no navegador.

## 9. Integrantes da equipe

<table>
  <tr>
    <td align="center">
      <a href="https://github.com/gabinaiare">
        <img src="https://github.com/gabinaiare.png?size=100" width="100" height="100" alt="Foto de gabinaiare"><br>
        <sub><b>Gabrielle Naiare</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/mariafr73">
        <img src="https://github.com/mariafr73.png?size=100" width="100" height="100" alt="Foto de mariafr73"><br>
        <sub><b>Maria</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/Mrlyriff">
        <img src="https://github.com/Mrlyriff.png?size=100" width="100" height="100" alt="Foto de Mrlyriff"><br>
        <sub><b>Mrlyriff</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/Levi2804">
        <img src="https://github.com/Levi2804.png?size=100" width="100" height="100" alt="Foto de Levi2804"><br>
        <sub><b>Levi</b></sub>
      </a>
    </td>
  </tr>
</table>

## 10. Status atual do desenvolvimento

**Fase:** MVP em evolução.

| Módulo | Status |
| --- | --- |
| Autenticação e recuperação de senha | Implementado |
| Veículos | Implementado |
| Passageiros | Implementado |
| Viagens | Implementado |
| Passagens (venda, cancelamento, comprovante) | Implementado |
| Encomendas (status, histórico, comprovante) | Implementado |
| Pagamentos (dinheiro, Pix, cartão, fiado) | Implementado |
| Relatórios (consulta e exportação CSV) | Implementado |
| Perfil do motorista | Implementado |
| PWA (instalação no celular) | Parcialmente implementado |
| Testes automatizados | Parcialmente implementado (cobertura inicial) |

**Próximos passos:** *(liste aqui o que ainda falta, por exemplo: integração de pagamento online, notificações aos passageiros, ampliação dos testes, etc.)*

## Licença

Distribuído sob a licença MIT. Veja o arquivo [LICENSE](LICENSE).
