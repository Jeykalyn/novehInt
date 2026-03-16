@extends('admin.layout')
@section('page-title', isset($project) ? 'Edit Project' : 'Add Project')
@section('content')
<div style="max-width:600px">
    <form action="{{ isset($project) ? route('admin.portfolio.update',$project) : route('admin.portfolio.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($project)) @method('PATCH') @endif

        <div style="background:var(--base-white);border:1px solid var(--border);border-radius:10px;padding:24px;margin-bottom:16px">
            <div class="form-group">
                <label class="form-label">Project Title</label>
                <input class="form-input" name="title" value="{{ old('title',$project->title??'') }}" placeholder="e.g. Brooklyn Loft" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <input class="form-input" name="location" value="{{ old('location',$project->location??'') }}" placeholder="New York">
                </div>
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category">
                        @foreach(['Residential','Bedroom','Kitchen','Commercial','Hospitality','Details'] as $cat)
                        <option value="{{ $cat }}" {{ old('category',$project->category??'')===$cat?'selected':'' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label class="form-label">Year</label>
                    <input class="form-input" name="year" type="number" value="{{ old('year',$project->year??date('Y')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="published" {{ old('status',$project->status??'')==='published'?'selected':'' }}>Published</option>
                        <option value="draft" {{ old('status',$project->status??'')==='draft'?'selected':'' }}>Draft</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-textarea" name="description" rows="3">{{ old('description',$project->description??'') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Project Images</label>
                <label class="upload-area" style="display:block;cursor:pointer">
                    <input type="file" name="images[]" multiple accept="image/*" style="display:none" onchange="document.getElementById('fc').textContent=this.files.length+' file(s) selected'">
                    <div style="font-size:20px;opacity:.4;margin-bottom:6px">↑</div>
                    <div style="font-size:12px;color:var(--muted)">Drop images or <span style="color:var(--accent2);font-weight:600">browse</span></div>
                    <div id="fc" style="font-size:10px;color:var(--accent2);margin-top:4px"></div>
                </label>
                @if(isset($project))
                @php $existingImages = $project->getImages(); @endphp
                @if(count($existingImages))
                <div style="margin-top:10px;">
                    <div style="font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.06em;text-transform:uppercase;margin-bottom:6px;">
                        Current Images ({{ count($existingImages) }})
                    </div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        @foreach($existingImages as $img)
                        <img src="{{ $img }}" style="width:72px;height:60px;object-fit:cover;border-radius:6px;border:1px solid var(--border);" onerror="this.style.opacity='.3'">
                        @endforeach
                    </div>
                    <label style="display:flex;align-items:center;gap:6px;margin-top:8px;font-size:11px;color:var(--muted);cursor:pointer;">
                        <input type="checkbox" name="replace_images" value="1" style="accent-color:var(--accent);">
                        Replace all existing images with new uploads
                    </label>
                </div>
                @endif
                @endif
            </div>
        </div>
        <div style="display:flex;gap:8px">
            <button type="submit" class="btn-primary" style="padding:10px 24px;font-size:12px">
                {{ isset($project) ? 'Update Project' : 'Save Project' }}
            </button>
            <a href="{{ route('admin.portfolio') }}" style="padding:10px 16px;border:1px solid var(--border);border-radius:999px;font-size:11px;color:var(--muted);text-decoration:none">Cancel</a>
        </div>
    </form>
</div>
@endsection