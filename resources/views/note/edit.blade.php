@extends('layouts.app')

@setions('content')

<a href="{{ route('note.index') }}">back</a>

<form method="POST" action="{{ route('note.update', $note->id ) }}">
    @method('PUT')
    @csrf
    <label>Title</label>
    <input type="text" name="title" value="{{ $note->title }}"/>

    <label>Description</label>
    <input type="text" name="title" value="{{ $note->descrription }}"/>
    <label>Done:</label>
    <select name="done">
        <option value="0">false</option>
        <option value="1">true</option>
    </select>
    <label>Autor</label>
        <input type="text" name="author" value="{{ $note->author }}"/>

        <input type="submit" value="update">

</form>