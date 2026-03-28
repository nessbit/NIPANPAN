<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        //$notes = Note::where('done','==','0')->get();
        return view('note.index', ["notes"=> $notes]);
    }
    
     public function create()
     {
        return view('note.create');
    //     $note = new Note;
    //     $note->title= "Titulo #4";
    //     $note ->description ="Descripcion de la nota";
    //     $note -> done=0;
    //     $note->author="manuel";
    //     $note->save();

        // Note::create([
        //     "title" => "titulo #5",
        //     "description" => "Descripcion de la nota 5",
        //     "done" =>0,
        //     "author" => "Luis M"

        // ]);
        // return redirect()->route('note.index');
     }
    //
    public function store(Request $request)
    {
                Note::create([
            "title" => $request->title,
            "description" => $request->description,
            "done" => $request->done,
            "author" => $request->author

        ]);
        return redirect()->route('note.index');
    }
    public function edit($note) 
    {
        $myNote = Note::find($note);
        return view('note.edit', ["note"=> $myNote]);
    }

    public function update(Request $request, Note $note)
    {
        $note->update($request->all());
        return redirect()->route('note.index');
    }
        public function destroy(Request $request, Note $note)
    {
        $note->delete();
        return redirect()->route('note.index');
    }
    
}
