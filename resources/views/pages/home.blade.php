@extends('layouts.app')

@section('title', 'Exportlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Auckland</p>
        <h1>Exportlog</h1>
        <p>Exportlog records an export: the set, the format, the date, and who ran it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Exports</a>
        </div>
        <ul><li><strong>Set</strong> — stored on each Data Export record.</li><li><strong>Format</strong> — stored on each Data Export record.</li><li><strong>Ran</strong> — stored on each Data Export record.</li><li><strong>Who</strong> — stored on each Data Export record.</li></ul>
    </div>
</section>
@endsection
