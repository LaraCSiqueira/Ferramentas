<div class="mt-5">
    @if (session()->has('error'))
     <div class="alert alert-danger">
        {{ session('error') }}
     </div>
    @endif

    @if (session()->has('success'))
     <div class="alert alert-success">
        {{ session('success') }}
     </div>
    @endif

    <div class="mb-3">
        <input type="text" wire:model.live='search'
        placeholder="Pesquisar..." class="form-control">
    </div>

    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">NOME</th>
                <th scope="col">VALOR</th>
                <th scope="col">QNTD . ESTOQUE</th>
                <th scope="col">QNTD. MINIMA</th>
                <th scope="col">AÇÕES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produtos as $p)
                <tr>
                    <th scope="row">{{ $p->id }}</th>
                    <td>{{ $p->nome }}</td>
                    <td>{{ $p->valor }}</td>
                    <td>{{ $p->qntd_estoque }}</td>
                    <td>{{ $p->qntd_minima }}</td>
                    <td>
                        <a href="{{ route('produto.edit', ['id' => $p->id]) }}"
                            class="btn btn-sm btn-info">EDITAR</a>

                        <button wire:click='delete({{ $p->id }})'
                            class="btn btn-sm btn-danger">EXCLUIR</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
