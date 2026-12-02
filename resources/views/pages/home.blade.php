@extends('layouts.app')

@section('title', 'Danaalms')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Danaalms</h1>
        <p>Danaalms records a gift to a temple or teacher, the amount, and whether it was given with a named purpose.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Dana</a></div>
        <ul><li><strong>Donor</strong> — recorded on each dana row.</li><li><strong>Given</strong> — recorded on each dana row.</li><li><strong>Amount</strong> — recorded on each dana row.</li><li><strong>Purpose</strong> — recorded on each dana row.</li><li><strong>Center</strong> — recorded on each dana row.</li><li><strong>Receipt</strong> — recorded on each dana row.</li><li><strong>Note</strong> — recorded on each dana row.</li></ul>
    </div>
</section>
@endsection
