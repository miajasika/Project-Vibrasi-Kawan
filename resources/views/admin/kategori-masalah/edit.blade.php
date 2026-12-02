@extends('layouts.app')
@section('title', 'Ubah Kategori Masalah')
@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● MASTER DATA</span>
        <h1>Ubah Kategori</h1>
    </div>
</div>
<section class="vk-panel">
    <form method="POST" action="{{ route('admin.kategori-masalah.update', $kategori) }}">
        @csrf
        @method('PUT')
        @include('admin.kategori-masalah.form')
    </form>
</section>
@endsection
