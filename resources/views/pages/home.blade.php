@extends('layouts.app')

@section('title', 'Lumenridge Imaging')
@section('meta_description', 'Charlotte outpatient imaging with modality boards, referral windows, and report turnaround — so every scan file is ready before appointment day.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenridge<br>Imaging</h1>
        <p>Charlotte outpatient imaging with modality boards, referral windows, and report turnaround — so every scan file is ready before appointment day.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule an imaging exam</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse modalities</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenridge runs outpatient MRI, CT, ultrasound, digital X-ray, interventional lite procedures, and referring-provider portals across Charlotte metro franchise sites.</p>
        <div class="grid-3">
            @foreach([
                ['mri-exam','MRI Exam','Magnet slots with clear status.','https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80'],
                ['ct-exam','CT Exam','Contrast kits on inventory.','https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80'],
                ['ultrasound-exam','Ultrasound Exam','Room holds that stick.','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte books Lumenridge</h2>
        <p class="lede">An imaging franchise desk that treats modalities, referrals, and contrast kits as one ops board — not siloed center spreadsheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Modality boards that stick</h3>
                <p>MRI/CT slots live on the exam job.</p>
            </div>
            <div class="panel">
                <h3>Contrast kits on inventory</h3>
                <p>Supply SKUs decrement against open scans.</p>
            </div>
            <div class="panel">
                <h3>ERP-run franchise sites</h3>
                <p>Referrals, invoices, and reports share one system.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>5</strong> Centers online</div>
                    <div class="metric"><strong>$265k</strong> Weekly exams</div>
                    <div class="metric"><strong>18h</strong> Avg report TAT</div>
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
