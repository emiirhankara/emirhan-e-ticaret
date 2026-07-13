@extends('layouts.app')
@section('content')
    <div class="container">
        <h1>Sepetim</h1>
        <p>Sepetinizde şu anda {{ count(session('cart', [])) }} ürün var.</p>
    </div>
