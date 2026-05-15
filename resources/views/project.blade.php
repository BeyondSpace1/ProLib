@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="/" class="text-cyan-400 hover:text-cyan-300 flex items-center mb-6">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Back to Library
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2">
            <h1 class="text-4xl font-extrabold text-white mb-6">{{ $project->title }}</h1>
            <img src="{{ $project->image_url ?? 'https://via.placeholder.com/800x450?text=Project+Thumbnail' }}" alt="{{ $project->title }}" class="w-full h-96 object-cover rounded-3xl mb-8 shadow-2xl">
            
            <div class="prose prose-invert max-w-none">
                <h2 class="text-2xl font-bold text-white mb-4">Project Overview</h2>
                <p class="text-slate-300 text-lg leading-relaxed mb-8">{{ $project->description }}</p>
                
                <h2 class="text-2xl font-bold text-white mb-4">Technology Stack</h2>
                <div class="flex flex-wrap gap-3 mb-8">
                    @foreach($project->tech_stack as $tech)
                    <span class="px-4 py-2 bg-slate-800 text-cyan-400 font-medium rounded-xl border border-slate-700">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>

            <div class="glass p-8 rounded-3xl mt-12">
                <h2 class="text-2xl font-bold text-white mb-6">Insights & Stats</h2>
                <div class="h-64">
                    <canvas id="projectChart"></canvas>
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="glass p-8 rounded-3xl">
                <h2 class="text-xl font-bold text-white mb-6">Developer Info</h2>
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        {{ substr($project->student_name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-white font-bold">{{ $project->student_name }}</p>
                        <p class="text-slate-400 text-sm">Batch of 2025</p>
                    </div>
                </div>
                <button onclick="contactDev()" class="w-full py-4 bg-cyan-500 hover:bg-cyan-600 text-white font-bold rounded-2xl transition shadow-lg shadow-cyan-500/20 mb-4">
                    Get Contact Info
                </button>
                <div class="flex gap-4">
                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="flex-1 py-3 bg-slate-800 hover:bg-slate-700 text-white text-center rounded-xl transition border border-slate-700">GitHub</a>
                    @endif
                    @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" class="flex-1 py-3 bg-slate-800 hover:bg-slate-700 text-white text-center rounded-xl transition border border-slate-700">Live Demo</a>
                    @endif
                </div>
            </div>

            <div class="glass p-8 rounded-3xl">
                <h2 class="text-xl font-bold text-white mb-4">Quick Links</h2>
                <ul class="space-y-3 text-slate-400">
                    <li><a href="#" class="hover:text-cyan-400">Project Documentation</a></li>
                    <li><a href="#" class="hover:text-cyan-400">Final Presentation</a></li>
                    <li><a href="#" class="hover:text-cyan-400">Architecture Diagram</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function contactDev() {
        Swal.fire({
            title: 'Contact Developer',
            html: `
                <div class="text-left">
                    <p class="mb-2"><strong>Name:</strong> {{ $project->student_name }}</p>
                    <p class="mb-4"><strong>Email:</strong> <a href="mailto:{{ $project->student_contact }}" class="text-cyan-500">{{ $project->student_contact }}</a></p>
                    <p class="text-sm text-slate-500 italic">Please mention "ProLib Inquiry" in your subject line.</p>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Great, thanks!',
            confirmButtonColor: '#06b6d4'
        });
    }

    // Chart.js implementation
    const ctx = document.getElementById('projectChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Complexity', 'UI/UX', 'Documentation', 'Scalability', 'Innovation'],
            datasets: [{
                label: 'Project Metrics',
                data: [85, 92, 78, 88, 95],
                backgroundColor: 'rgba(6, 182, 212, 0.2)',
                borderColor: 'rgba(6, 182, 212, 1)',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    ticks: { color: '#94a3b8' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8' }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
@endsection