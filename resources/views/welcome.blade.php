@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden py-16 sm:py-24 mb-12">
    <div class="text-center">
        <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-6xl mb-6">
            Inspiration for the <span class="text-cyan-400">Next Generation</span>
        </h1>
        <p class="mt-4 text-xl text-slate-400 max-w-2xl mx-auto">
            Discover a curated library of final-year projects from previous batches. Learn, build, and innovate.
        </p>
    </div>
    <!-- 3D Hero Element Container -->
    <div id="hero-3d" class="h-64 mt-8 flex justify-center items-center">
        <canvas id="three-canvas" class="rounded-xl shadow-2xl shadow-cyan-500/20"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="projects-grid">
    @foreach($projects as $project)
    <div class="project-card glass rounded-2xl overflow-hidden hover:scale-105 transition-transform duration-300 flex flex-col opacity-0" data-id="{{ $project->id }}">
        <img src="{{ $project->image_url ?? 'https://via.placeholder.com/800x450?text=Project+Thumbnail' }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
        <div class="p-6 flex-grow">
            <h3 class="text-xl font-bold text-white mb-2">{{ $project->title }}</h3>
            <p class="text-slate-400 text-sm line-clamp-3 mb-4">{{ $project->description }}</p>
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($project->tech_stack as $tech)
                <span class="px-2 py-1 bg-slate-800 text-cyan-400 text-xs rounded-md border border-slate-700">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
        <div class="p-6 pt-0 flex justify-between items-center">
            <a href="{{ route('projects.show', $project) }}" class="text-cyan-400 hover:text-cyan-300 font-semibold flex items-center">
                View Details
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <button class="like-btn text-slate-500 hover:text-red-500 transition-colors flex items-center gap-1" data-id="{{ $project->id }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                <span class="like-count">0</span>
            </button>
        </div>
    </div>
    @endforeach
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Anime.js Staggered Animation
        anime({
            targets: '.project-card',
            translateY: [50, 0],
            opacity: [0, 1],
            delay: anime.stagger(100),
            easing: 'easeOutExpo',
            duration: 1200
        });

        // Gun.js for Likes
        const gun = Gun(['https://gun-manhattan.herokuapp.com/gun']);
        const likes = gun.get('prolib-likes-v1');

        $('.like-btn').each(function() {
            const btn = $(this);
            const id = btn.data('id');
            const projectLikes = likes.get('project-' + id);

            projectLikes.on(function(data) {
                btn.find('.like-count').text(data ? data.count : 0);
            });

            btn.click(function() {
                projectLikes.once(function(data) {
                    const current = (data && data.count) ? data.count : 0;
                    projectLikes.put({ count: current + 1 });
                    Swal.fire({
                        title: 'Liked!',
                        text: 'Thanks for showing appreciation!',
                        icon: 'success',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            });
        });

        // Three.js + Cannon.js Hero Element
        initHero3D();
    });

    function initHero3D() {
        const canvas = document.querySelector('#three-canvas');
        const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        renderer.setSize(400, 200);

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(45, 2, 0.1, 100);
        camera.position.set(0, 0, 10);

        const light = new THREE.DirectionalLight(0xffffff, 1);
        light.position.set(1, 1, 2);
        scene.add(light);
        scene.add(new THREE.AmbientLight(0x404040));

        // Physics World
        const world = new CANNON.World();
        world.gravity.set(0, -9.82, 0);

        const material = new THREE.MeshPhongMaterial({ color: 0x06b6d4 });
        const geometry = new THREE.BoxGeometry(1, 1, 1);
        
        const cubes = [];
        const bodies = [];

        function addCube() {
            const mesh = new THREE.Mesh(geometry, material);
            mesh.position.set((Math.random() - 0.5) * 4, 5, (Math.random() - 0.5) * 2);
            scene.add(mesh);
            cubes.push(mesh);

            const body = new CANNON.Body({
                mass: 1,
                shape: new CANNON.Box(new CANNON.Vec3(0.5, 0.5, 0.5))
            });
            body.position.set(mesh.position.x, mesh.position.y, mesh.position.z);
            world.addBody(body);
            bodies.push(body);
        }

        // Floor for physics
        const groundBody = new CANNON.Body({ mass: 0 });
        groundBody.addShape(new CANNON.Plane());
        groundBody.quaternion.setFromAxisAngle(new CANNON.Vec3(1, 0, 0), -Math.PI / 2);
        groundBody.position.set(0, -2, 0);
        world.addBody(groundBody);

        setInterval(() => {
            if (cubes.length < 15) addCube();
        }, 1000);

        function animate() {
            requestAnimationFrame(animate);
            world.step(1/60);
            for(let i=0; i<cubes.length; i++) {
                cubes[i].position.copy(bodies[i].position);
                cubes[i].quaternion.copy(bodies[i].quaternion);
            }
            renderer.render(scene, camera);
        }
        animate();
    }
</script>
@endpush
@endsection