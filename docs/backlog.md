# Backlog do Produto – Rota Fácil

Backlog atualizado com histórias de usuário, prioridade e status de implementação.

**Legenda de prioridade:** Alta (essencial ao MVP) · Média (importante) · Baixa (desejável)
**Legenda de status:** ✅ Implementado · 🟡 Parcialmente implementado · ❌ Não implementado

| ID | História de usuário | Prioridade | Status | Protótipo (`Frontend/html`) | Código (`backend/`) |
|----|---------------------|:---------:|:------:|-----------------------------|---------------------|
| US01 | Como motorista, quero me cadastrar e entrar no sistema para acessar apenas os meus dados. | Alta | ✅ | `cadastro.html`, `login.html` | `AuthController`, `views/auth/` |
| US02 | Como motorista, quero recuperar minha senha por link para voltar a acessar o sistema. | Média | ✅ | `recuperar-acesso.html` | `RecuperarAcessoController`, `views/auth/recuperar-acesso` |
| US03 | Como motorista, quero cadastrar meus veículos (placa, modelo, capacidade) para programar viagens. | Alta | ✅ | `veiculos.html` | `VeiculoController`, `Models/Veiculo`, `views/veiculos/` |
| US04 | Como motorista, quero cadastrar passageiros e ver quanto cada um me deve (fiado). | Alta | ✅ | `clientes.html` | `PassageiroController`, `Models/Passageiro`, `views/passageiros/` |
| US05 | Como motorista, quero programar viagens sem conflito de horário no mesmo veículo. | Alta | ✅ | `viagens.html` | `ViagemController`, `Models/Viagem`, `views/viagens/` |
| US06 | Como motorista, quero vender passagem escolhendo o assento, sem duplicar assento na viagem. | Alta | ✅ | `passagens.html` | `PassagemController`, `Models/Passagem`, `views/passagens/` |
| US07 | Como motorista, quero cancelar uma passagem informando o motivo, ou trocá-la de viagem. | Média | ✅ | `passagens.html` | `PassagemController@cancelar`, `@alterarViagem` |
| US08 | Como passageiro, quero receber um comprovante da passagem para ter segurança na compra. | Média | ✅ | `comprovante.html` | `PassagemController@comprovante`, `views/passagens/comprovante` |
| US09 | Como motorista, quero registrar encomendas (remetente, destinatário, valor) para controlar o que transporto. | Alta | ✅ | `encomendas.html` | `EncomendaController`, `Models/Encomenda`, `views/encomendas/` |
| US10 | Como motorista, quero atualizar o status da encomenda e ver o histórico para saber o que está em transporte ou entregue. | Alta | ✅ | `encomendas.html` | `EncomendaController@atualizarStatus`, `Models/MovimentacaoEncomenda` |
| US11 | Como motorista, quero registrar pagamentos em dinheiro, Pix, cartão ou fiado (inclusive parcial) para saber o que falta receber. | Alta | ✅ | `passagens.html`, `encomendas.html` | `PassagemController@receber`, `EncomendaController@receber`, `Models/Pagamento` |
| US12 | Como motorista, quero relatórios por período e exportação em CSV para acompanhar meu faturamento. | Média | ✅ | `relatorios.html` | `RelatorioController`, `views/relatorios/` |
| US13 | Como motorista, quero ver o painel inicial com o resumo das viagens para ter visão geral do dia. | Média | ✅ | `index.html` | `DashboardController`, `views/dashboard` |
| US14 | Como motorista, quero editar meu perfil e foto. | Baixa | ✅ | `perfil.html` | `PerfilController`, `views/perfil/` |

## Resumo

| Status | Quantidade |
|--------|:----------:|
| ✅ Implementado | 14 |
| 🟡 Parcialmente implementado | 0 |
| ❌ Não implementado | 0 |
