@extends('layouts.app')

@section('title', 'Rosterwell Talent')
@section('meta_description', 'Temp desks, contract specialists, and direct-hire searches for Twin Cities employers — a staffing agency that tracks reqs, screens, and placements without spreadsheet fog.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rosterwell<br>Talent</h1>
        <p>Temp desks, contract specialists, and direct-hire searches for Twin Cities employers — a staffing agency that tracks reqs, screens, and placements without spreadsheet fog.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Open a req</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See staffing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rosterwell fills temp roles, contract specialists, direct-hire searches, payroll of record, skills assessments, and volume hiring projects across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['temp-staffing','Temp Staffing','Shifts covered with clear notes.','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80'],
                ['direct-hire','Direct Hire','Scorecard-led permanent searches.','https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1600&q=80'],
                ['contract-roles','Contract Roles','Specialists for project windows.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Minneapolis staffs with Rosterwell</h2>
        <p class="lede">A staffing agency that treats role scorecards and interview stages as project work — not a pile of resumes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Scorecard first</h3>
                <p>Must-haves and nice-to-haves lock before outreach starts.</p>
            </div>
            <div class="panel">
                <h3>Stage clarity</h3>
                <p>Screens, interviews, and offers live on the placement job.</p>
            </div>
            <div class="panel">
                <h3>Billable ops</h3>
                <p>Temp hours, contracts, and direct-hire fees invoice cleanly.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rosterwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>54</strong> Open reqs</div>
                    <div class="metric"><strong>$110k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> Active temps</div>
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
