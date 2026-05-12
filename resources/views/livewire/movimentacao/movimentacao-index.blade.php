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

    <div class="container">
        <h2 class="mb-4">Gestão de Estoque</h2>

        <div class="mb-3">
            <input type="text" wire:model.live='search' placeholder="Pesquisar..." class="form-control">
        </div>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">PRODUTO</th>
                    <th scope="col">USUÁRIO</th>
                    <th scope="col">DATA DA MOVIMENTAÇÃO</th>
                    <th scope="col">QUANTIDADE MOVIMENTADA</th>
                    <th scope="col">TIPO DE MOVIMENTAÇÃO</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movimentacaos as $m)
                    <tr>
                        {{-- <th scope="row">{{ $m->id }}</th> --}}
                        <td>{{ $m->produto_id }} : {{ $m->produto->nome }}</td>
                        <td>{{ $m->user->name }} : {{ $m->user->name }}</td>
                        <td>{{ Carbon\Carbon::parse($m->data_movimentacao)->format('d/m/Y') }}</td>
                        <td>{{ $m->quantidade }}</td>
                        <td>
                            @if ($m->tipo == 'entrada')
                                <span class="badge bg-primary">ENTRADA</span>
                            @else
                                <span class="badge bg-danger">SAÍDA</span>
                            @endif
                        </td>

                        <td>
                            <button wire:click='delete({{ $m->id }})'
                                class="btn btn-sm btn-danger">Excluir</button>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
