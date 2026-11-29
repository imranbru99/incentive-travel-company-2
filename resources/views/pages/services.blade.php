@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meritspan provides program briefs, destination-match desks, celebration stacks, kit routing, lodging logistics, and trip-week support across Nashville incentive travel corridors.</p>
        <div class="grid-3">
            @foreach([
                ['program-brief','Program Brief','https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1600&q=80'],
                ['destination-match-desk','Destination Match Desk','https://images.unsplash.com/photo-1518505052926-efa7a7a06ba5?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-stack','Celebration Stack','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1600&q=80'],
                ['kit-routing','Kit Routing','https://images.unsplash.com/photo-1491555103944-7c647fd857a2?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-logistics','Lodging Logistics','https://images.unsplash.com/photo-1510798831973-493206d7f864?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
