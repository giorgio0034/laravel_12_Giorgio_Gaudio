<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateArticle extends Component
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


    public function store()
    {

    $this->validate();
    //$post = Post::create([
            //'title' => $this->title
            //'content' => $this->content
        //]);

        Article::create([
            'title'=>$this->title,
            'subtitle'=>$this->subtitle,
            'body'=>$this->body,
        ]);

        //$this->clearform();
        $this->reset();

        //redirect()->back()->with()
        session()->flash('message', 'Articolo creato correttamente.');


    }


    protected function clearform(){
        $this->title="";
        $this->subtitle="";
        $this->body="";
    }


    public function render()
    {
        return view('livewire.create-article');
    }
}
