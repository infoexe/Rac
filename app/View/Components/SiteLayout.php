<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SiteLayout extends Component
{
    public function __construct(public ?string $title = null, public ?string $description = null) {}
    public function render() { return view('layouts.site'); }
}
