@php
    $bagEdicao = $errors->getBag('edicao_passagem_' . $passagem->id);
    $selecaoEdicao = $bagEdicao->any() ? (string) old('destino_assento') : $viagem->id . ':' . $passagem->assento;
    $viagemSelecionada = explode(':', $selecaoEdicao)[0];
    if (! $viagensEdicao->contains(fn ($opcao) => (string) $opcao->id === $viagemSelecionada)) {
        $viagemSelecionada = (string) $viagem->id;
    }
    $formasEdicao = $passagem->pagamentos->where('situacao', 'pago')->pluck('forma')->filter()->unique()->map(fn ($forma) => match ($forma) {
        'pix' => 'Pix', 'dinheiro' => 'Dinheiro', 'cartao' => 'Cartão', 'transferencia' => 'Transferência', default => ucfirst($forma),
    })->implode(', ');
@endphp
<section class="janela" id="editar-passageiro-{{ $passagem->id }}" aria-label="Editar passagem">
    <a class="fundo-janela" href="#detalhe-viagem-{{ $viagem->id }}" aria-label="Fechar painel"></a>
    <section class="painel" role="dialog" aria-modal="true" aria-labelledby="editar-passageiro-{{ $passagem->id }}-titulo" tabindex="-1">
        <header class="painel-cabecalho">
            <div>
                <span class="marca-painel">ROTA FÁCIL</span>
                <h2 id="editar-passageiro-{{ $passagem->id }}-titulo">Editar passagem</h2>
            </div>
            <a class="fechar-painel" href="#detalhe-viagem-{{ $viagem->id }}" aria-label="Fechar">×</a>
        </header>
        <form class="formulario" method="POST" action="{{ route('passagens.alterar-viagem', $passagem->id) }}" id="form-editar-passagem-{{ $passagem->id }}">
            @csrf
            @method('PUT')
            <div class="grade-formulario">
                @foreach ($bagEdicao->all() as $erro)
                    <p class="erro-formulario largura-total">{{ $erro }}</p>
                @endforeach
                <label class="largura-total">
                    Passageiro
                    <input type="text" value="{{ $passagem->passageiro->nome }}" readonly>
                </label>
                <label class="largura-total">
                    Viagem
                    <select data-viagem-edicao required>
                        @foreach ($viagensEdicao as $opcao)
                            <option value="{{ $opcao->id }}" @selected((string) $opcao->id === $viagemSelecionada)>{{ $opcao->origem }} → {{ $opcao->destino }} · {{ $opcao->saida->format('d/m/Y • H:i') }}</option>
                        @endforeach
                    </select>
                </label>
                @foreach ($viagensEdicao as $opcao)
                    @php
                        $ocupadosEdicao = $opcao->passagens->where('id', '!=', $passagem->id)->pluck('assento')->map(fn ($a) => (int) $a)->all();
                        $mapaAtivo = (string) $opcao->id === $viagemSelecionada;
                    @endphp
                    <div class="largura-total" data-mapa-edicao="{{ $opcao->id }}" @if (! $mapaAtivo) hidden style="display:none" @endif>
                        <p class="nota">{{ $opcao->origem }} → {{ $opcao->destino }} • {{ $opcao->saida->format('d/m/Y • H:i') }}</p>
                        <fieldset class="campo-assentos" @disabled(! $mapaAtivo)>
                            <legend class="sr-only">Mapa de assentos</legend>
                            <p class="frente">FRENTE DO VEÍCULO</p>
                            <div class="assentos">
                                @for ($a = 1; $a <= $opcao->capacidade; $a++)
                                    <label class="assento">
                                        <input type="radio" name="destino_assento" value="{{ $opcao->id }}:{{ $a }}" aria-label="Assento {{ sprintf('%02d', $a) }}" required
                                            @disabled(in_array($a, $ocupadosEdicao, true))
                                            @checked($mapaAtivo && $selecaoEdicao === ($opcao->id . ':' . $a) && ! in_array($a, $ocupadosEdicao, true))>
                                        <span>{{ sprintf('%02d', $a) }}</span>
                                    </label>
                                @endfor
                            </div>
                        </fieldset>
                        <div class="legenda">
                            <span><i class="livre"></i> Livre</span>
                            <span><i class="ocupado"></i> Ocupado</span>
                            <span><i class="selecionado"></i> Selecionado</span>
                        </div>
                    </div>
                @endforeach
                <label>
                    Valor da passagem (R$)
                    <input type="text" value="{{ number_format($passagem->valor, 2, ',', '.') }}" readonly>
                </label>
                <label>
                    Situação do pagamento
                    <input type="text" value="{{ $passagem->situacao_pagamento }}" readonly>
                </label>
                <label class="largura-total">
                    Forma de pagamento
                    <input type="text" value="{{ $formasEdicao ?: 'Não recebido' }}" readonly>
                </label>
                <p class="nota largura-total">O valor e os pagamentos registrados serão mantidos. O assento anterior será liberado ao salvar a alteração.</p>
            </div>
            <div class="acoes">
                <a class="botao secundario" href="#detalhe-viagem-{{ $viagem->id }}">Cancelar</a>
                <button type="submit" class="botao">Salvar alterações</button>
            </div>
        </form>
        <script>
            (function () {
                const formulario = document.getElementById('form-editar-passagem-{{ $passagem->id }}');
                const viagem = formulario.querySelector('[data-viagem-edicao]');
                const mapas = formulario.querySelectorAll('[data-mapa-edicao]');
                function atualizarMapa() {
                    mapas.forEach(function (mapa) {
                        const ativo = mapa.dataset.mapaEdicao === viagem.value;
                        mapa.hidden = !ativo;
                        mapa.style.display = ativo ? '' : 'none';
                        mapa.querySelector('fieldset').disabled = !ativo;
                        if (!ativo) {
                            mapa.querySelectorAll('input[type="radio"]').forEach(function (assento) {
                                assento.checked = false;
                            });
                        }
                    });
                }
                viagem.addEventListener('change', atualizarMapa);
                atualizarMapa();
                formulario.addEventListener('submit', function (evento) {
                    if (!formulario.querySelector('fieldset:not([disabled]) input[type="radio"]:checked:not([disabled])')) {
                        evento.preventDefault();
                        alert('Selecione um assento disponível.');
                    }
                });
            })();
        </script>
    </section>
</section>
