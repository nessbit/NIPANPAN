
@extends('layouts.app')


@section('content')
<a href="{{route('note.create')}}">Create new note</a>
<h1 class="title">Vista de Notas</h1>

<div class="cards-container">
    @foreach($notes as $note)
        <div class="card">
          <h2 class="card-title">{{ $note->title }} || {{ $note->description }} || <a href="{{ route('note.edit',$note->id) }}">Edit</a> || <a href="#">Delete</a> 
        <form method= "POST" action="{{ route('note.destroy', $note->id) }}">
            @method('DELETE')
            @csrf
            <input type="submit" value="DELETE"/>
        </form>
</h2>   
</div>  
     
    @endforeach
</div>
@endsection
