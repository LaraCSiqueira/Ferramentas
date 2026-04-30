<div class="mt-5">
    <form class="row g-3" wire:submit.prevent='store' style="max-width: 700px;">
        <div class="col-12">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" placeholder="Digite seu nome aqui" wire:model='nome'>
        </div>
        <div class="col-12">
            <label for="valor" class="form-label">Valor</label>
            <input type="text" class="form-control" id="valor" placeholder="ex: R$10,00" wire:model='valor'>
        </div>
        <div class="col-md-12">
            <label for="qntd_estoque" class="form-label">Qntd. Estoque</label>
            <input type="text" class="form-control" id="qntd_estoque" wire:model='qntd_estoque'>
        </div>
        <div class="col-md-2">
            <label for="qntd_minima" class="form-label">Qntd. Mínima</label>
            <input type="text" class="form-control" id="qntd_minima" wire:model='qntd_minima'>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Salvar informações</button>
        </div>
    </form>
</div>
