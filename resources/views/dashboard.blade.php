@extends('layouts.app')

@section('content')
<div class="mb-12 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-white">Your Dashboard</h1>
        <p class="text-slate-400 mt-2">Welcome back, {{ auth()->user()->name }}! Manage your projects and track their impact.</p>
    </div>
    <a href="{{ route('projects.create') }}" class="px-6 py-3 bg-cyan-500 hover:bg-cyan-600 text-white font-bold rounded-xl transition shadow-lg shadow-cyan-500/20">
        + Upload New Project
    </a>
</div>

@if(session('success'))
    <div class="glass p-4 rounded-xl text-cyan-400 mb-8 border-cyan-500/30">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($projects as $project)
    <div class="project-card glass rounded-2xl overflow-hidden flex flex-col" data-id="{{ $project->id }}">
        <img src="{{ $project->image_url ?? 'https://via.placeholder.com/800x450?text=Project+Thumbnail' }}" alt="{{ $project->title }}" class="w-full h-40 object-cover">
        <div class="p-6 flex-grow">
            <h3 class="text-xl font-bold text-white mb-2">{{ $project->title }}</h3>
            <p class="text-slate-400 text-sm line-clamp-2 mb-4">{{ $project->description }}</p>
            <div class="flex flex-wrap gap-2">
                @foreach($project->tech_stack as $tech)
                <span class="px-2 py-1 bg-slate-800 text-cyan-400 text-xs rounded-md border border-slate-700">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
        <div class="p-6 pt-0 flex justify-between items-center border-t border-slate-800/50">
            <div class="text-slate-400 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                <span class="like-count font-bold text-white" data-id="{{ $project->id }}">0</span> Likes
            </div>
            <a href="{{ route('projects.show', $project) }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-semibold">View Stats</a>
        </div>
    </div>
    @empty
    <div class="col-span-full glass p-12 rounded-3xl text-center">
        <div class="w-16 h-16 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-2">No projects yet</h3>
        <p class="text-slate-400 mb-6">You haven't uploaded any projects to the library.</p>
        <a href="{{ route('projects.create') }}" class="text-cyan-400 hover:underline">Upload your first project now &rarr;</a>
    </div>
    @endforelse
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Gun.js for Likes tracking in Dashboard
        const gun = Gun(['https://gun-manhattan.herokuapp.com/gun']);
        const likes = gun.get('prolib-likes-v1');

        $('.like-count').each(function() {
            const span = $(this);
            const id = span.data('id');
            const projectLikes = likes.get('project-' + id);

            projectLikes.on(function(data) {
                span.text(data ? data.count : 0);
            });
        });
    });
</script>
@endpush
@endsection
