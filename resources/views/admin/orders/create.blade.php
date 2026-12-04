@extends('layouts.app')

@section('title', 'Новый заказ')

@section('content')
    <h1>Новый заказ</h1>

    @include('admin.orders._form', ['order' => null])
@endsection
