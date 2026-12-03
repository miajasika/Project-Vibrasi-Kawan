@extends('layouts.app')
@section('title', 'Buka Slot')
@section('content')
<div class="vk-page-heading"><div><h1>Buka Slot Baru</h1></div></div>
<section class="vk-panel">@include('psikolog.jadwal._form', ['action' => route('psikolog.jadwal.store')])</section>
@endsection
