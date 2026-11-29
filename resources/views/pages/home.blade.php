@extends('layouts.app')

@section('title', 'Meritspan Incentive Travel')
@section('meta_description', 'Nashville incentive travel with reward boards, destination windows, and celebration holds on one chart - not a spreadsheet that loses the next gala night.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Meritspan<br>Incentive Travel</h1>
        <p>Nashville incentive travel with reward boards, destination windows, and celebration holds on one chart - not a spreadsheet that loses the next gala night.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan incentive travel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse incentive services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meritspan provides program briefs, destination-match desks, celebration stacks, kit routing, lodging logistics, and trip-week support across Nashville incentive travel corridors.</p>
        <div class="grid-3">
            @foreach([
                ['program-brief','Program Brief','Dates and rewards captured first.','https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1600&q=80'],
                ['destination-match-desk','Destination Match Desk','Venue notes before tickets.','https://images.unsplash.com/photo-1518505052926-efa7a7a06ba5?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-stack','Celebration Stack','Events through last close.','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Nashville teams choose Meritspan</h2>
        <p class="lede">An incentive travel company that treats program briefs, destination desks, and celebration logistics as one continuum teams can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Reward boards that stick</h3>
                <p>Destinations and program notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Destination windows that do not drift</h3>
                <p>Celebration holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run incentive ops</h3>
                <p>Programs, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Meritspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> Incentive programs in pipeline</div>
                    <div class="metric"><strong>$920k</strong> Booking pipeline</div>
                    <div class="metric"><strong>14</strong> Open brief slots</div>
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
