<?php

namespace App\Livewire;

use App\Models\Poll;
use Livewire\Component;

class CreatePoll extends Component
{
    public $question = '';

    public $options = ['', ''];

    protected $rules = [
        'question' => 'required|string|min:5|max:500',
        'options' => 'required|array|min:2|max:10',
        'options.*' => 'required|string|min:1|max:255',
    ];

    protected $messages = [
        'question.required' => 'La question est requise.',
        'question.min' => 'La question doit contenir au moins 5 caractères.',
        'options.min' => 'Il faut au moins 2 options.',
        'options.*.required' => 'Chaque option doit avoir un texte.',
        'options.*.max' => 'Une option ne peut pas dépasser 255 caractères.',
    ];

    public function addOption()
    {
        if (count($this->options) < 10) {
            $this->options[] = '';
        }
    }

    public function removeOption($index)
    {
        if (count($this->options) > 2) {
            unset($this->options[$index]);
            $this->options = array_values($this->options);
        }
    }

    public function submit()
    {
        $this->validate();

        $filteredOptions = array_filter($this->options, fn ($o) => trim($o) !== '');

        if (count($filteredOptions) < 2) {
            session()->flash('error', 'Il faut au moins 2 options remplies.');

            return;
        }

        $poll = Poll::create([
            'question' => $this->question,
            'is_active' => true,
        ]);

        foreach ($filteredOptions as $optionText) {
            $poll->options()->create(['text' => trim($optionText)]);
        }

        return redirect()->route('polls.show', $poll);
    }

    public function render()
    {
        return view('livewire.create-poll');
    }
}
