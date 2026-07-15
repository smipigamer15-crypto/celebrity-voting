@extends('layouts.app')

@section('title', 'Add Celebrity')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.celebrities.index') }}" class="text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <h1 class="text-3xl font-black text-gradient">
            <i class="fas fa-user-plus text-purple-400 mr-3"></i>Add Celebrity
        </h1>
    </div>

    <form action="{{ route('admin.celebrities.store') }}" method="POST" enctype="multipart/form-data" class="glass rounded-2xl p-8 space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">
                <i class="fas fa-user mr-2"></i>Name <span class="text-red-400">*</span>
            </label>
            <input type="text" name="name" required
                   class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500"
                   placeholder="Leonardo DiCaprio">
            @error('name')
                <p class="text-red-400 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">
                <i class="fas fa-image mr-2"></i>Photo
            </label>
            <div class="flex items-center gap-4">
                <input type="file" name="photo" accept="image/*" id="photo-upload"
                       class="hidden">
                <label for="photo-upload" 
                       class="glass rounded-xl px-6 py-3 cursor-pointer hover:bg-white/10 transition-all flex items-center gap-2">
                    <i class="fas fa-cloud-upload-alt text-blue-400"></i>
                    Choose Photo
                </label>
                <span id="file-name" class="text-gray-500 text-sm">No file selected</span>
            </div>
            <div id="image-preview" class="mt-4 hidden">
                <img id="preview-img" src="" alt="Preview" class="w-32 h-32 rounded-xl object-cover border-2 border-purple-500/30">
            </div>
            @error('photo')
                <p class="text-red-400 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
            <p class="text-xs text-gray-500 mt-1">
                <i class="fas fa-info-circle mr-1"></i>
                Leave empty to skip
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">
                <i class="fas fa-star mr-2"></i>ELO Rating
            </label>
            <input type="number" name="elo_rating" value="1200" min="100" max="3000"
                   class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('elo_rating')
                <p class="text-red-400 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full glass rounded-xl py-4 font-semibold hover:bg-white/10 transition-all flex items-center justify-center gap-2 text-gradient">
            <i class="fas fa-plus-circle"></i>
            Add Celebrity
        </button>
    </form>
</div>

@push('scripts')
<script>
document.getElementById('photo-upload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('file-name').textContent = file.name;
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('preview-img').src = event.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection