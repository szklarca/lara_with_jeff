

===============================================================
12-26-28,2026 Controllers and Validation
-------------------------------------------

1) php artisan make:controller
and we gave it manually Resource Idea
IdeaController Class that has 7 actions correponding to the 7 routes

2) we can inline Validation in the controller (Jeff preferes this way) or we can create a class
    php artisan make:request 
    StoreIdeaRequest

3) we can display errors like that:
    a) long validation:
        @if ($errors->has('description'))
            <p class="text-xs text-red-500 mt-1">{{ $errors->first('description') }}</p>
        @endif
    b) using @errors and $message;
    c) or we can abstract errors into a separate component
    



================================================================
Splitting the two jobs solves both halves of the problem:
• $attributes lets anything pass straight through to the HTML element automatically, even attributes you never thought of when you built the component.
• @props acts as the filter that catches your own custom component options (like color or label) so they become PHP variables instead of leaking into the HTML alongside id and wire:model.

@props work with components;
@props take precedent over attributes, if no $title as attribute defaults to 'AS';
$title works without props -Lara magic, but it is better for a number of reasons to be explicit
