@extends('layouts.app')

@section('title', 'Редактирование заказа №'.$order->id)

@section('content')
    <h1>Редактирование заказа № {{ $order->id }}</h1>

    @include('admin.orders._form', ['order' => $order])
@endsection
