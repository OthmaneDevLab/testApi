@extends('form')

@section('title', 'Formulaire')

@section('content')
    <form action="/store"  method="post">
    <input type = "hidden" name = "_token" value = "<?php echo csrf_token() ?>">
    FirstName:<input type="text"name='firstName'/>
    Lastname:<input type="text"name='lastname'/>
    A:<input type="number"name='a'/>
    B:<input type="number"name='b'/>
    <input type="submit" value="Register"/>
</form>
@endsection