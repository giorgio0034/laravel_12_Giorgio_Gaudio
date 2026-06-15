<?php

namespace App\Livewire;

use Livewire\Attributes\Validate;
use Livewire\Component;

class EditArticle extends Component
{

#[Validate('required', message: 'Il titolo è obbligatorio')]
#[Validate('min:5', message: 'il titolo è troppo corto.')]
public $title;
#[Validate('required', message: 'Il sottotitolo è obbligatorio')]
#[Validate('min:5', message: 'Your title is too short.')]
public $subtitle;
#[Validate('required', message: 'Please enter a title.')]
#[Validate('min:5', message: 'Your title is too short.')]
public $body;

public $article;



    //Muount: Quando devo valorizzare degli attributi nella visualizzazione del componente
    public function mount()
    {
        $this->title = $this->article->title;
        $this->subtitle = $this->article->subtitle;
        $this->body = $this->article->body;
    }

    // ...









    public function updateArticle()
    {

    $this->validate();
    //$post = Post::create([
            //'title' => $this->title
            //'content' => $this->content
        //]);

      //  Article::create([
        //    'title'=>$this->title,
          //  'subtitle'=>$this->subtitle,
            // 'body'=>$this->body,
    //    ]);

$this->article->update([
            'title'=>$this->title,
          'subtitle'=>$this->subtitle,
            'body'=>$this->body
]);

        //$this->clearform();
        $this->reset();

        //redirect()->back()->with()
        session()->flash('message', 'Articolo aggiornato correttamente.');


    }









public function render()
    {

    // $this->title= $this->article->title; //!Non si fa
        return view('livewire.edit-article');
    }
}
