@extends('layouts.app')

@section('title', 'Edit ' . $celebrity->name)

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.celebrities.index') }}" class="text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <h1 class="text-3xl font-black text-gradient">
            <i class="fas fa-user-edit text-blue-400 mr-3"></i>Edit {{ $celebrity->name }}
        </h1>
    </div>

    @if ($errors->any())
        <div class="glass rounded-xl p-4 mb-6 border border-red-500/30 bg-red-500/10">
            <div class="flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                <span class="font-semibold">Please fix these errors:</span>
            </div>
            <ul class="mt-2 space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-red-400 text-sm flex items-center gap-2">
                        <i class="fas fa-times-circle text-xs"></i>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.celebrities.update', $celebrity->id) }}" method="POST" enctype="multipart/form-data" class="glass rounded-2xl p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="flex flex-col items-center gap-4">
            <div class="relative">
                <img src="{{ $celebrity->photo_url ?? '/images/placeholder.jpg' }}" 
                     alt="{{ $celebrity->name }}"
                     id="current-photo"
                     class="w-32 h-32 rounded-full object-cover border-4 border-purple-500/30">
            </div>
            
            <div class="flex items-center gap-4">
                <input type="file" name="photo" accept="image/*" id="photo-upload"
                       class="hidden">
                <label for="photo-upload" 
                       class="glass rounded-xl px-6 py-3 cursor-pointer hover:bg-white/10 transition-all flex items-center gap-2">
                    <i class="fas fa-cloud-upload-alt text-blue-400"></i>
                    Change Photo
                </label>
                <span id="file-name" class="text-gray-500 text-sm">No file selected</span>
            </div>
            <div id="image-preview" class="hidden">
                <img id="preview-img" src="" alt="Preview" class="w-32 h-32 rounded-xl object-cover border-2 border-purple-500/30">
            </div>
            <p class="text-xs text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                Leave empty to keep current photo
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">
                <i class="fas fa-user mr-2"></i>Name <span class="text-red-400">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $celebrity->name) }}" required
                   class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('name')
                <p class="text-red-400 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    <i class="fas fa-star mr-2"></i>ELO
                </label>
                <input type="number" name="elo_rating" value="{{ old('elo_rating', $celebrity->elo_rating) }}" min="100" max="3000"
                       class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    <i class="fas fa-trophy text-green-400 mr-2"></i>Wins
                </label>
                <input type="number" name="wins" value="{{ old('wins', $celebrity->wins) }}" min="0"
                       class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    <i class="fas fa-times text-red-400 mr-2"></i>Losses
                </label>
                <input type="number" name="losses" value="{{ old('losses', $celebrity->losses) }}" min="0"
                       class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
        </div>

        <button type="submit" class="w-full glass rounded-xl py-4 font-semibold hover:bg-white/10 transition-all flex items-center justify-center gap-2 text-gradient">
            <i class="fas fa-save"></i>
            Save Changes
        </button>
    </form>

    <form action="{{ route('admin.celebrities.destroy', $celebrity->id) }}" method="POST" 
          onsubmit="return confirm('Delete this celebrity forever?')"
          class="mt-4">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full glass rounded-xl py-4 font-semibold text-red-400 hover:bg-red-500/10 transition-all flex items-center justify-center gap-2">
            <i class="fas fa-trash-alt"></i>
            Delete Celebrity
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
            document.getElementById('current-photo').src = event.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection