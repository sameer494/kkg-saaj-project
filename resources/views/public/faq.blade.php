@extends('layouts.app')

@section('title', 'FAQ — Kisan Khidmat Ghar Saaj')

@section('content')

<section class="page-banner" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
    <div class="container">
        <h1><i class="bi bi-question-circle"></i> <span data-i18n="page.faq.title">Frequently Asked Questions</span></h1>
        <p class="mb-0 text-white-50">Answers to common questions about our services</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <!-- Search -->
                <div class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text bg-success text-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="faqSearch" placeholder="Search questions…" oninput="filterFAQ()">
                    </div>
                </div>

                @foreach ($categories as $category)
                    <div class="mb-4 faq-category" data-category="{{ $category }}">
                        <h4 class="mb-3" style="color: var(--kkg-green);">{{ $category }}</h4>
                        <div class="accordion" id="faq-{{ Str::slug($category) }}">
                            @foreach ($faqs->where('category', $category) as $faq)
                                <div class="accordion-item mb-2 border-0 shadow-sm faq-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c-{{ $faq->id }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h2>
                                    <div id="faq-c-{{ $faq->id }}" class="accordion-collapse collapse" data-bs-parent="#faq-{{ Str::slug($category) }}">
                                        <div class="accordion-body text-muted">
                                            {{ $faq->answer }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- Still have questions? -->
                <div class="card mt-5 border-0" style="background: linear-gradient(135deg, #e8f5e9, #f1f8e9);">
                    <div class="card-body p-4 text-center">
                        <h4 style="color: var(--kkg-green);">Still have questions?</h4>
                        <p class="text-muted">Our team is here to help. Reach out to us anytime.</p>
                        <a href="{{ route('contact') }}" class="btn btn-kkg-green me-2"><i class="bi bi-headset"></i> Contact Us</a>
                        <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}" target="_blank" class="btn btn-success"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function filterFAQ() {
    const query = document.getElementById('faqSearch').value.toLowerCase();
    document.querySelectorAll('.faq-item').forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(query) ? '' : 'none';
    });
    // Hide category headers with no visible items
    document.querySelectorAll('.faq-category').forEach(cat => {
        const visible = cat.querySelectorAll('.faq-item:not([style*="none"])').length;
        cat.style.display = visible > 0 ? '' : 'none';
    });
}
</script>

@endsection
