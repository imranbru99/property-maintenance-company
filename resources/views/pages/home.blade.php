@extends('layouts.app')

@section('title', 'Holdstead Property Care')
@section('meta_description', 'Grounds routes, common-area repairs, and unit turns with work-order photos Charlotte PMs can audit — one maintenance desk, not a stack of vendor texts.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Holdstead<br>Property Care</h1>
        <p>Grounds routes, common-area repairs, and unit turns with work-order photos Charlotte PMs can audit — one maintenance desk, not a stack of vendor texts.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a maintenance plan</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See property services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Holdstead offers grounds maintenance, common-area repairs, unit turns, HVAC filter programs, pressure washing, and after-hours board-ups for Charlotte multifamily and HOA portfolios.</p>
        <div class="grid-3">
            @foreach([
                ['grounds-maintenance','Grounds Maintenance','Published mow and litter routes.','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['unit-turn','Unit Turn / Make-Ready','Checklist turns before keys go out.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['common-area-repair','Common-Area Repair','Lobby and amenity fixes with photos.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Charlotte PMs pick Holdstead</h2>
        <p class="lede">Maintenance crews who treat work orders like inventory — dated, photographed, and closed in the ERP.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Route-based grounds</h3>
                <p>Mow and litter routes publish weekly so boards know when crews hit each site.</p>
            </div>
            <div class="panel">
                <h3>Turn checklists</h3>
                <p>Make-ready lists cover paint, filters, and fixtures before keys go out.</p>
            </div>
            <div class="panel">
                <h3>ERP work orders</h3>
                <p>Invoices and stock pull against the same ticket the tech closed.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Holdstead ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Open WOs</div>
                    <div class="metric"><strong>$112k</strong> Contract pipeline</div>
                    <div class="metric"><strong>9</strong> Sites on route</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
