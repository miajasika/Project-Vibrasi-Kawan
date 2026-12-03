@extends('layouts.app')
@section('title', 'Ubah Slot')
@section('content')
<div class="vk-page-heading"><div><h1>Ubah Slot</h1></div></div>
<section class="vk-panel">@include('psikolog.jadwal._form', ['action' => route('psikolog.jadwal.update', $jadwal)])</section>
@endsection
