<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $produto_id;
    public $nome;
    public $valor;
    public $qntd_estoque;
    public $qntd_minima;

    public function mount($id){
        $produto = Produto::find($id);

        if($produto == null){
            session()->flash('error', 'Não encontrado');
             return redirect()->route('produto.index');
        }

        $this->produto_id=$produto->id;
        $this->nome = $produto->nome;
        $this->valor = $produto->valor;
        $this->qntd_estoque = $produto->qntd_estoque;
        $this->qntd_minima = $produto->qntd_minima;

    }

    public function update()
    {
        $produto = Produto::find($this->produto_id);

        if ($produto == null) {
            session()->flash('error', 'Não encontrado');
            return redirect()->route('produto.index');
        }

        $produto->nome = $this->nome;
        $produto->valor = $this->valor;
        $produto->qntd_estoque = $this->qntd_estoque;
        $produto->qntd_minima = $this->qntd_minima;

        $produto->save();

        session()->flash('success', 'Atualizado!');
        return redirect()->route('produto.index');
    }
    
    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
