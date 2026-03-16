@extends('layouts.app')
@section('title','Contact — Nové Interiors')
@push('styles')
<style>
.contact-wrap{display:grid;grid-template-columns:1fr 1.4fr;gap:64px;padding:64px 0 80px;align-items:start;}
@media(max-width:768px){.contact-wrap{grid-template-columns:1fr;}}
.contact-title{font-family:"EB Garamond",serif;font-size:clamp(32px,4vw,52px);font-weight:600;letter-spacing:-.02em;margin-bottom:10px;}
.contact-sub{font-size:14px;color:var(--muted);margin-bottom:36px;line-height:1.7;}
.ci{display:flex;align-items:flex-start;gap:14px;margin-bottom:24px;}
.ci-ico{width:42px;height:42px;background:rgba(231,183,182,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
.ci-lbl{font-weight:700;font-size:14px;margin-bottom:2px;}
.ci-val{font-size:13px;color:var(--muted);}
.saved-banner{background:rgba(231,183,182,.15);border:1px solid rgba(231,183,182,.35);border-radius:12px;padding:14px 16px;margin-bottom:18px;display:none;}
.saved-banner-title{font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-weight:700;margin-bottom:8px;}
.saved-tag{display:inline-block;background:linear-gradient(135deg,rgba(240,201,199,.7),rgba(231,183,182,.7));border-radius:999px;padding:4px 10px;font-size:11px;font-weight:700;margin:2px;color:rgba(28,20,20,.75);}
.fl{margin-bottom:16px;}
.fl label{display:block;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);font-weight:700;margin-bottom:5px;}
.fl input,.fl textarea{width:100%;padding:11px 14px;border:1px solid var(--line2);border-radius:8px;background:white;font-family:inherit;font-size:13px;color:var(--text);outline:none;transition:border-color .2s;}
.fl input:focus,.fl textarea:focus{border-color:var(--nude);}
.fl textarea{height:110px;resize:vertical;}
.submit-btn{width:100%;background:rgba(28,20,20,.92);color:white;border:none;border-radius:999px;padding:14px;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;letter-spacing:.04em;transition:background .2s;}
.submit-btn:hover{background:rgba(28,20,20,.80);}
.form-note{font-size:11px;color:var(--muted);text-align:center;margin-top:10px;}
.success-msg{display:none;background:rgba(231,183,182,.15);border:1px solid rgba(231,183,182,.35);border-radius:12px;padding:24px;text-align:center;margin-top:12px;}
.success-msg h3{font-family:"EB Garamond",serif;font-size:24px;font-weight:600;margin-bottom:8px;}
.success-msg p{font-size:13px;color:var(--muted);line-height:1.7;}
</style>
@endpush

@section('content')
<div class="container">
    <div class="contact-wrap">
        <div>
            <h1 class="contact-title">Let's Connect</h1>
            <p class="contact-sub">Ready to transform your space? Reach out for inquiries, consultations, or simply to say hello.</p>
            <div class="ci"><div class="ci-ico">✉</div><div><div class="ci-lbl">Email Us</div><div class="ci-val">hello@noveinteriors.com</div></div></div>
            <div class="ci"><div class="ci-ico">◎</div><div><div class="ci-lbl">Follow Us</div><div class="ci-val">@noveinteriors</div></div></div>
            <div class="ci"><div class="ci-ico">⊙</div><div><div class="ci-lbl">Studio</div><div class="ci-val">New York, NY · By Appointment Only</div></div></div>
        </div>

        <div>
            {{-- Saved projects banner --}}
            <div class="saved-banner" id="savedBanner">
                <div class="saved-banner-title">Your saved projects — included with this inquiry</div>
                <div id="savedTags"></div>
            </div>

            <form id="contactForm" action="{{ route('contact.send') }}" method="POST">
                @csrf
                <input type="hidden" name="saved_projects" id="savedProjectsInput">

                <div class="fl">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Your full name" required value="{{ old('name') }}">
                    @error('name')<span style="font-size:11px;color:#c0392b;">{{ $message }}</span>@enderror
                </div>
                <div class="fl">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="your@email.com" required value="{{ old('email') }}">
                    @error('email')<span style="font-size:11px;color:#c0392b;">{{ $message }}</span>@enderror
                </div>
                <div class="fl">
                    <label>Message</label>
                    <textarea name="message" placeholder="Tell us about your project..." required>{{ old('message') }}</textarea>
                    @error('message')<span style="font-size:11px;color:#c0392b;">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="submit-btn">Send Message →</button>
                <p class="form-note">We'll respond within 24–48 hours</p>
            </form>

            @if(session('success'))
            <div class="success-msg" style="display:block">
                <h3>Thank you!</h3>
                <p>We've received your message and will be in touch within 24–48 hours.<br>A confirmation email is on its way to you.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const SAVED_KEY = 'nude_studio_saved_v2'; // matches landing page key
    const getSaved  = () => { try { return JSON.parse(localStorage.getItem(SAVED_KEY) || '[]'); } catch(e) { return []; } };

    const saved  = getSaved();
    const banner = document.getElementById('savedBanner');
    const tags   = document.getElementById('savedTags');
    const input  = document.getElementById('savedProjectsInput');

    if (saved.length > 0) {
        // Collect title from every .p-card / card on the page (not available here),
        // so we read from the DOM data stored in localStorage alongside the IDs.
        // Fallback: use the saved IDs but strip the "portfolio::" prefix for display.
        const labels = saved.map(id => {
            // Try to get stored title from localStorage (set when user saves)
            const titleKey = 'nove_title_' + id;
            const stored   = localStorage.getItem(titleKey);
            if (stored) return stored;
            // Fallback: strip prefix, replace dashes/underscores with spaces
            return id.replace(/^portfolio::/i, '').replace(/[-_]/g, ' ');
        });

        banner.style.display = 'block';
        tags.innerHTML = labels.map(t => `<span class="saved-tag">${t}</span>`).join('');
        // Send the clean labels (not raw IDs) so the owner sees real project names
        input.value = labels.join(', ');
    }
})();
</script>
@endpush