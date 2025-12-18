<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RadioGroup extends Component
{
    /**
     * Create a new component instance.
     */

    public function render(): View
    {
        return view('components.radio-group');
    }
    public string $name;
    public array $options;

    public function __construct(string $name, array $options)
    {
        $this->name = $name;
        $this->options = $options;
    }
public function iptionsWithLabels(): array
{
    return array_is_list($this->options) ? 
 array_combine($this->options, $this->options)
  : $this->options;
}
}