@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8 flex-wrap gap-4">
        <div>
            <h1 class="text-4xl font-black text-gradient">
                <i class="fas fa-user-cog text-purple-400 mr-3"></i>Admin Panel
            </h1>
            <p class="text-gray-400 mt-2">
                <i class="fas fa-users mr-2"></i>Manage Celebrities
            </p>
        </div>
        <div class="flex gap-3 flex-wrap">
            <!-- Logout button -->
            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="glass rounded-xl px-6 py-3 hover:bg-white/10 transition-all flex items-center gap-2 text-red-400">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
            
            <a href="{{ route('admin.celebrities.create') }}" 
               class="glass rounded-xl px-6 py-3 hover:bg-white/10 transition-all flex items-center gap-2">
                <i class="fas fa-plus-circle text-green-400"></i>
                Add
            </a>
            <a href="/{{ session('locale', 'uk') }}" 
               class="glass rounded-xl px-6 py-3 hover:bg-white/10 transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left text-blue-400"></i>
                Back to Site
            </a>
        </div>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="glass rounded-xl p-4 mb-6 border border-green-500/30 bg-green-500/10 flex items-center gap-3">
            <i class="fas fa-check-circle text-green-400 text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="glass rounded-xl p-4 mb-6 border border-red-500/30 bg-red-500/10 flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Bulk Upload -->
    <div class="glass rounded-2xl p-6 mb-8">
        <h3 class="text-lg font-semibold mb-4">
            <i class="fas fa-upload text-blue-400 mr-2"></i>Bulk Upload
        </h3>
        <form action="{{ route('admin.celebrities.bulk-upload') }}" method="POST" class="flex flex-wrap gap-4">
            @csrf
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="celebrities[0][name]" placeholder="Celebrity Name" 
                       class="w-full glass rounded-xl px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="celebrities[1][name]" placeholder="Celebrity Name" 
                       class="w-full glass rounded-xl px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <button type="submit" class="glass rounded-xl px-6 py-2 hover:bg-white/10 transition-all flex items-center gap-2">
                <i class="fas fa-plus text-green-400"></i>
                Add All
            </button>
        </form>
        <p class="text-xs text-gray-500 mt-2">
            <i class="fas fa-info-circle mr-1"></i>
            Add more fields by copying the line
        </p>
    </div>

    <!-- Table -->
    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-white/10 bg-white/5">
                        <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-gray-500">
                            <i class="fas fa-hashtag mr-1"></i>ID
                        </th>
                        <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-gray-500">
                            <i class="fas fa-image mr-1"></i>Photo
                        </th>
                        <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-gray-500">
                            <i class="fas fa-user mr-1"></i>Name
                        </th>
                        <th class="px-6 py-4 text-right text-xs uppercase tracking-wider text-gray-500">
                            <i class="fas fa-star mr-1"></i>ELO
                        </th>
                        <th class="px-6 py-4 text-right text-xs uppercase tracking-wider text-gray-500">
                            <i class="fas fa-trophy mr-1"></i>W/L
                        </th>
                        <th class="px-6 py-4 text-right text-xs uppercase tracking-wider text-gray-500">
                            <i class="fas fa-cog mr-1"></i>Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($celebrities as $celebrity)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 text-gray-500">#{{ $celebrity->id }}</td>
                        <td class="px-6 py-4">
                            <div class="relative group">
                                <img src="{{ $celebrity->photo_url ?? '/images/placeholder.jpg' }}" 
                                     alt="{{ $celebrity->name }}"
                                     class="w-12 h-12 rounded-full object-cover border-2 border-white/10 group-hover:border-purple-400 transition-all">
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $celebrity->name }}</td>
                        <td class="px-6 py-4 text-right text-purple-400 font-bold">{{ $celebrity->elo_rating }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-green-400"><i class="fas fa-check mr-1"></i>{{ $celebrity->wins }}</span>
                            <span class="text-gray-600 mx-1">/</span>
                            <span class="text-red-400"><i class="fas fa-times mr-1"></i>{{ $celebrity->losses }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.celebrities.edit', $celebrity->id) }}" 
                                   class="text-blue-400 hover:text-blue-300 transition-colors p-2 glass rounded-lg hover:bg-white/10 inline-flex items-center gap-1"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.celebrities.destroy', $celebrity->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Delete this celebrity forever?')"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-400 hover:text-red-300 transition-colors p-2 glass rounded-lg hover:bg-white/10 inline-flex items-center gap-1"
                                            title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-users-slash text-4xl block mb-4 text-gray-600"></i>
                            No celebrities found. Add your first one!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $celebrities->links() }}
    </div>
</div>
@endsection