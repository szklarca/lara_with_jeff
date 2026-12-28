<?php

use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;
//use App\Models\Idea;



Route::get('/ideas', [IdeaController::class, 'index']);
Route::get('/ideas/create', [IdeaController::class, 'create']);
Route::post('/ideas', [IdeaController::class, 'store']);
Route::get('/ideas/{idea}', [IdeaController::class, 'show']);
Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit']);
Route::patch('/ideas/{idea}', [IdeaController::class, 'update']);
Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy']);



Route::view('/contact', 'contact'); # alt syntax, fine for simple data

Route::view('/about', 'about', [
    'experience' => 'preparing skulls dug up in cementaries for anatomy study',
    'city' => 'Zoliborz'
    
]);





//%%%%%%%%%%%%%%%%%%%%%% temp code

// use Illuminate\Support\Facades\DB;

/*
==============================================

Route::get('/ideas/{id}', function ($id) {

    $idea = Idea::find($id);
    if (is_null($idea)) {
        abort(404);
    }
    
    $idea = Idea::findOrFail($id);

    

    return view('ideas.show', [
        'idea' => $idea,
    ]);
});
========================================================

Route::get('/ideas', function () {

    // session()->forget('ideas'); I used to to removed jammed [] error
    // $ideas = session()->get('ideas', []);
    // dd($ideas);
    // $ideas = DB::table('ideas')->get(); # collection object
    // $idea = Idea::find(1);
    // $ideas = Idea::all();
    // $ideas = Idea::where('status', 'pending')->get();
    // return $ideas[0]->description;

    $ideas = Idea::query() // Eloquent query builder uses Lara's Conditionable
        ->when(request('status'), 
                function ($query, $status) {
                    $query->where('status', $status);
        })
        ->get();

         ===============
         public function when($value, callable $callback)
        {
         if ($value) {
            return $callback($this, $value) ?? $this;
        }

        return $this; // $this refers to eloquent query builder object
        }
        ================
        
    $ideas = Idea::all();

    return view('ideas.index', [
        'ideas' => $ideas,
    ]);
});
=======================================

 //Temporary fix for clearing data from session
Route::get('/delete-ideas', function () {
    session()->forget('ideas');
    return redirect('/');
});
===========================================

$idea = request('idea');

    if ($idea) {
        session()->push('ideas', $idea);
    }
==========================

Routes before Controller refactoring, last three saved, but the changes followed the same pattern:
     that is the callback is out and its body is moded to the Controller methods named appropriatelly so the Routes can reference to it in the signature:

// edit
Route::get('/ideas/{idea}/edit', function (Idea $idea) {

    return view('ideas.edit', [
        'idea' => $idea,
    ]);
});


// update
Route::patch('/ideas/{idea}', function (Idea $idea) {
    
    $idea->update([
            'description' => request('description'),
    ]);

    return redirect("/ideas/{$idea->id}");
});



// destroy
Route::delete('/ideas/{idea}', function (Idea $idea) {

    $idea->delete();

    return redirect('/ideas');
});

*/