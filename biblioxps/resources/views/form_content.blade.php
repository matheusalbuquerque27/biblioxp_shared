<section class="eigthth_panel" id="form">
    <div class="box">
        <h1><span>Cadastre-se</span> <span>para fazer parte!</span></h1>
        <p>Nos ajude a construir um ecossistema que reúnirá educadores que vão se conectar com a próxima geração!​</p>
    </div>
    <div class="container">
        <form action="/lead" method="post" id="lead-form">
            @csrf
            
            {{-- Honeypot - campo invisível para detectar bots --}}
            <input type="text" name="website" id="website" style="display:none !important;" tabindex="-1" autocomplete="off">
            
            {{-- Timestamp para validar tempo de preenchimento --}}
            <input type="hidden" name="form_token" id="form_token" value="{{ time() }}">
            
            <div class="form-panel">
                <div class="form-control">
                    <label for="nome">Nome:</label>
                    <input type="text" name="nome" id="nome" placeholder="Como podemos chamá-lo?" required>
                </div>
                <div class="form-control">
                    <label for="email">E-mail:</label>
                    <input type="email" name="email" id="email" placeholder="Qual o seu melhor e-mail?" required>
                </div>
                <div class="form-control">
                    <label for="telefone">Nº de whatsapp:</label>
                    <input type="tel" name="telefone" id="telefone" placeholder="Nos deixa seu whatsapp?" required>
                </div>
                <div class="form-control">
                    <label for="instituicao">Instituição(escola ou igreja):</label>
                    <input type="text" name="instituicao" id="instituicao" placeholder="De qual instituição participa?" required>
                </div>
                <div class="form-control">
                    <input class="btn" type="submit" value="Cadastrar">
                </div>
            </div>
        </form>
    </div>{{-- container --}}
</section>

<script>
    // Atualiza o timestamp quando o formulário é carregado
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('form_token').value = Math.floor(Date.now() / 1000);
    });
</script>