<?php

use Livewire\Component;
use \App\Models\Option;

class Polls extends Component
{
    protected $listeners = [
        'pollCreated' => 'render'
        ];

 public function render()
    {
        $polls = \App\Models\Poll::with('options.votes')->latest()->get();

        return view('polls', ['polls' => $polls]);
    }

    public function vote(Option $option){
        $option->votes()->create();
    }
};
?>
