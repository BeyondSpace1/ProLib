@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('dashboard') }}" class="text-cyan-400 hover:text-cyan-300 flex items-center mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Dashboard
        </a>
        <h1 class="text-3xl font-bold text-white">Upload New Project</h1>
        <p class="text-slate-400 mt-2">Share your hard work with the next generation of students.</p>
    </div>

    <form action="{{ route('projects.store') }}" method="POST" class="glass p-8 rounded-3xl space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="title" class="text-sm font-medium text-slate-300">Project Title</label>
                <input type="text" name="title" id="title" required value="{{ old('title') }}"
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                @error('title') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="tech_stack" class="text-sm font-medium text-slate-300">Technology Stack (comma separated)</label>
                <input type="text" name="tech_stack" id="tech_stack" required placeholder="Laravel, Vue, Tailwind" value="{{ old('tech_stack') }}"
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                @error('tech_stack') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label for="description" class="text-sm font-medium text-slate-300">Detailed Description</label>
            <textarea name="description" id="description" rows="5" required
                class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="student_name" class="text-sm font-medium text-slate-300">Student Name</label>
                <input type="text" name="student_name" id="student_name" required value="{{ old('student_name', auth()->user()->name) }}"
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                @error('student_name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="student_contact" class="text-sm font-medium text-slate-300">Contact Info (Email/Phone)</label>
                <input type="text" name="student_contact" id="student_contact" required value="{{ old('student_contact', auth()->user()->email) }}"
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                @error('student_contact') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="github_url" class="text-sm font-medium text-slate-300">GitHub Repository URL (Optional)</label>
                <input type="url" name="github_url" id="github_url" value="{{ old('github_url') }}"
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                @error('github_url') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="demo_url" class="text-sm font-medium text-slate-300">Live Demo URL (Optional)</label>
                <input type="url" name="demo_url" id="demo_url" value="{{ old('demo_url') }}"
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                @error('demo_url') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full py-4 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white font-bold rounded-2xl transition shadow-lg shadow-cyan-500/20">
                Upload Project
            </button>
        </div>
    </form>
</div>
@endsection
