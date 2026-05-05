<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    
    public $nome;
    public $valor;
    public $qntd_estoque;
    public $qntd_minima;

    public function store(){
        Produto::create([
            'nome' => $this->nome,
            'valor' => $this->valor,
            'qntd_estoque' => $this->qntd_estoque,
            'qntd_minima' => $this->qntd_minima
        ]);

        session()->flash('success', 'Cadastrado');
        return redirect()->route('produto.index');
    }



    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
