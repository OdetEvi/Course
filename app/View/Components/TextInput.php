<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TextInput extends Component
{
    /**
     * Create a new component instance.
     */
    public ?string $value;
    public ?string $name;
    public ?string $placeholder;
    public ?string $id;
    public ?string $formRef;
    public ?string $type;

    public function __construct(
        ?string $value = null,
        ?string $name = null,
        ?string $placeholder = null,
        ?string $id = null,
        ?string $formRef = null,
        ?string $type = null,
    ) {
        $this->value = $value;
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->id = $id ?? $name;
        $this->type = $type;
        // Only show the clear (X) button when an explicit formRef is provided
        $this->formRef = $formRef;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.text-input');
    }
}
