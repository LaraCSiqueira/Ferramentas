<div class="mt-5">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">NOME</th>
                <th scope="col">VALOR</th>
                <th scope="col">QNTD . ESTOQUE</th>
                <th scope="col">QNTD. MINIMA</th>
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
                    <td>@social</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
