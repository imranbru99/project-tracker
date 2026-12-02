@extends('layouts.app')

@section('title', 'Jobtrack')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Jobtrack</h1>
        <p>Jobtrack names a project, the client, the status, and the date it should end.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Projects</a>
        </div>
        <ul><li><strong>Project</strong> — stored on each Project Tracker record.</li><li><strong>Client</strong> — stored on each Project Tracker record.</li><li><strong>Status</strong> — stored on each Project Tracker record.</li><li><strong>Should end</strong> — stored on each Project Tracker record.</li></ul>
    </div>
</section>
@endsection
