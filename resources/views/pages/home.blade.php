@extends('layouts.app')

@section('title', 'Vratlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Hinduism</p>
        <h1>Vratlog</h1>
        <p>Vratlog marks a vrat, the food you allowed yourself, and whether the fast was kept until the stated hour.</p>
        <p>Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Vrats</a></div>
        <ul><li><strong>Vrat</strong> — recorded on each vrats row.</li><li><strong>Day</strong> — recorded on each vrats row.</li><li><strong>Allowed food</strong> — recorded on each vrats row.</li><li><strong>Kept</strong> — recorded on each vrats row.</li><li><strong>Until</strong> — recorded on each vrats row.</li><li><strong>Type</strong> — recorded on each vrats row.</li><li><strong>Note</strong> — recorded on each vrats row.</li></ul>
    </div>
</section>
@endsection
