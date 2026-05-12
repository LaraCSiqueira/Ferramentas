<?php

namespace App\Livewire\Movimentacao;

use App\Models\Movimentacao;
use App\Models\Produto;
use Illuminate\Console\View\Components\Component as ComponentsComponent;
use Illuminate\View\Component as ViewComponent;
use Livewire\Component;

class MovimentacaoCreate extends Component
{
    public $produtos;
    public $idProdutoSelecionado;
    public $tipo = 'saida';
    public $quantidade_movimentada;
    public $data_movimentacao;
    public $alertaEstoqueBaixo;

    public function mount(){
        $this->produtos = Produto::orderBy('nome')->get();
        $this->data_movimentacao = now()->format('Y-m-d');
    }

    public function render()
    {
        return view('livewire.movimentacao.movimentacao-create');
    }

    public function store(){
        $produto = Produto::find($this->idProdutoSelecionado);

        if($produto->qntd_estoque < $this->quantidade_movimentada && $this->tipo == 'Saida'){
            $this->addError('quantidade_movimentada', 'Quantidade em estoque insuficiente');
            return;
        }

        //ATUALIZAR ESTOQUE
        if($this->tipo == "Entrada"){
    // -> 1 MANEIRA : $produto->qntd_estoque = $produto->qntd_estoque + $this->quantidade_movimentada
    // -> 2 MANEIRA : $produto->qntd_estoque += $this->quantidade_movimentada
    // -> 3 MANEIRA 
    $produto->increment('qntd_estoque', $this->quantidade_movimentada);
        } else {
    // -> 1 MANEIRA : $produto->qntd_estoque = $produto->qntd_estoque - $this->quantidade_movimentada
    // -> 2 MANEIRA : $produto->qntd_estoque -= $this->quantidade_movimentada
    // -> 3 MANEIRA
    $produto->decrement('qntd_estoque', $this->quantidade_movimentada);
        }

        //REGISTRAR MOVIMENTAÇÃO
        Movimentacao::create([
          'quantidade' => $this->quantidade_movimentada,
          'data_movimentacao' => $this->data_movimentacao,
          'tipo' => $this->tipo,
          'produto_id' => $this->idProdutoSelecionado,
          'user_id' => 1
        ]);

        $produto->update();

        //VERIFICAR ESTOQUE BAIXO
        $produto->refresh();
        if($produto->qndt_estoque < $produto->qntd_minima){
            $this->alertaEstoqueBaixo = "ALERTA! Estoque baixo para {$produto->nome}. Quantidade atual:{$produto->qntd_estoque}";
        } else {
            $this->alertaEstoqueBaixo ="";
        }

        session()->flash('message', 'Movimentação registrada com sucesso!');
        $this->reset(['quantidade_movimentada','tipo']);
        $this->produtos = Produto::orderBy('nome')->get();

    }
}
