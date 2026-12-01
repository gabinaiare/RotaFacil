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
  <img src="https://img.shields.io/badge/licença-MIT-green" alt="Licença MIT">
</p>

---

## Sobre o projeto

O **Rota Fácil** é um sistema web gerenciador de **passagens e encomendas** voltado para motoristas autônomos de vans e ônibus. Ele substitui o caderninho e as planilhas: o motorista cadastra seus veículos e viagens, vende passagens com escolha de assento, registra encomendas, controla pagamentos (inclusive fiado) e acompanha tudo em relatórios.

Projeto desenvolvido em grupo na disciplina de **Engenharia de Software** do curso de **Bacharelado Interdisciplinar em Tecnologia da Informação (BTI)** da UFERSA.

## Funcionalidades

- **Autenticação**: cadastro, login e recuperação de senha por link (com limite de tentativas).
- **Painel inicial**: visão geral das próximas viagens e do movimento do dia.
- **Veículos**: cadastro de vans e ônibus com placa, modelo, capacidade e situação (disponível/indisponível).
- **Passageiros**: cadastro com nome, CPF, telefone e endereço, além do controle de valores em aberto (fiado).
- **Viagens**: origem, destino, data/hora de saída, valor e capacidade. Possui os estados *agendada*, *em andamento*, *concluída* e *cancelada*, e impede conflito de horário no mesmo veículo.
- **Passagens**: venda com escolha de assento (sem duplicar assento ativo na mesma viagem), cancelamento com motivo e emissão de comprovante.
- **Encomendas**: remetente, destinatário, descrição e valor, com acompanhamento de status (*cadastrada → em transporte → disponível para retirada → entregue*) e histórico de movimentações.
- **Pagamentos**: dinheiro, Pix, cartão ou fiado, com suporte a pagamento parcial e recebimento posterior.
- **Relatórios**: resumo por período com valores recebidos e a receber, e exportação em CSV.
- **Perfil**: edição dos dados do motorista e foto.
- **PWA**: manifesto e service worker para instalar o sistema no celular.

## Tecnologias

| Camada | Tecnologias |
| --- | --- |
| Back-end | PHP 8.3+, Laravel 13 |
| Front-end | Blade, CSS, JavaScript, Tailwind CSS 4, Vite 8 |
| Banco de dados | SQLite (padrão de desenvolvimento); MySQL 8.4 disponível via Laravel Sail |
| Testes | PHPUnit |
| Ambiente opcional | Docker (Laravel Sail) |

## Estrutura do repositório

```
RotaFacil/
├── Frontend/                 # Protótipos estáticos em HTML/CSS das telas
│   ├── html/
│   ├── css/
│   └── assets/
├── backend/                  # Aplicação Laravel (sistema completo)
│   ├── app/
│   │   ├── Http/Controllers/ # Auth, Viagem, Passagem, Encomenda, Veículo, Relatório...
│   │   └── Models/           # User, Veiculo, Passageiro, Viagem, Passagem, Encomenda, Pagamento...
│   ├── database/
│   │   ├── migrations/       # Estrutura do banco de dados
│   │   └── seeders/          # Dados de demonstração
│   ├── public/               # CSS, imagens, manifest e service worker
│   ├── resources/views/      # Telas em Blade
│   ├── routes/web.php        # Rotas da aplicação
│   └── tests/
├── LICENSE
└── README.md
```

## Modelo de dados

Principais entidades: `users` (motoristas), `veiculos`, `passageiros`, `viagens`, `passagens`, `encomendas`, `movimentacoes_encomenda` e `pagamentos`. Cada motorista enxerga apenas os seus próprios dados.

## Como executar localmente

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

Depois, acesse **http://localhost:8000**.

## Equipe

<table>
  <tr>
    <td align="center">
      <a href="https://github.com/gabinaiare">
        <img src="https://github.com/gabinaiare.png?size=100" width="100" height="100" style="border-radius:50%" alt="Foto de gabinaiare"><br>
        <sub><b>Gabrielle Naiare</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/mariafr73">
        <img src="https://github.com/mariafr73.png?size=100" width="100" height="100" style="border-radius:50%" alt="Foto de mariafr73"><br>
        <sub><b>Maria</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/Mrlyriff">
        <img src="https://github.com/Mrlyriff.png?size=100" width="100" height="100" style="border-radius:50%" alt="Foto de Mrlyriff"><br>
        <sub><b>Mrlyriff</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/Levi2804">
        <img src="https://github.com/Levi2804.png?size=100" width="100" height="100" style="border-radius:50%" alt="Foto de Levi2804"><br>
        <sub><b>Levi</b></sub>
      </a>
    </td>
  </tr>
</table>

## Licença

Distribuído sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais informações.
