@extends('admin.layout')
@section('page-title','Homepage')
@section('content')
<div style="max-width:700px">
    <div style="background:var(--base-white);border:1px solid var(--border);border-radius:10px;overflow:hidden">
        <div style="height:150px;background:linear-gradient(135deg,var(--base-deeper),var(--base-deep));position:relative;display:flex;align-items:center;justify-content:center;">
            <div style="text-align:center">
                <div style="font-family:'EB Garamond',serif;font-size:22px;font-weight:600;color:var(--dark)">Elegant Spaces That Tell Your Story</div>
                <div style="font-size:9px;letter-spacing:.14em;text-transform:uppercase;color:var(--accent2);margin-top:4px">Thoughtful Design · Quiet Luxury</div>
            </div>
            <label style="position:absolute;top:10px;right:10px;background:rgba(253,250,248,.9);border:1px solid var(--border);border-radius:14px;padding:5px 12px;font-size:10px;cursor:pointer;color:var(--accent2)">
                <input type="file" accept="image/*" style="display:none" onchange="uploadHero(this)">
                ↑ Change Hero Image
            </label>
        </div>
        <form action="{{ route('admin.homepage.update') }}" method="POST" style="padding:16px">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
                <div class="form-group"><label class="form-label">Hero Title</label><input class="form-input" name="title" value="Elegant Spaces That Tell Your Story"></div>
                <div class="form-group"><label class="form-label">Hero Subtitle</label><input class="form-input" name="subtitle" value="Thoughtful Design | Quiet Luxury | Spatial Alchemy"></div>
                <div class="form-group"><label class="form-label">CTA Button Text</label><input class="form-input" name="cta" value="Book a Consultation"></div>
                <div class="form-group"><label class="form-label">Studio Location</label><input class="form-input" name="location" value="New York, NY"></div>
            </div>
            <button type="submit" class="btn-primary" style="padding:9px 20px;font-size:11px">Save Changes</button>
        </form>
    </div>
</div>
@endsection