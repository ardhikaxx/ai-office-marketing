<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — AI OFFICE MARKETING</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('partials.theme-tokens')
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
            background-color: var(--color-charcoal-brown-950);
            color: var(--color-charcoal-brown-50);
        }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-charcoal-brown-950 text-charcoal-brown-100 antialiased selection:bg-spicy-paprika-600 selection:text-pearl-beige-50">
    <div class="grid min-h-screen lg:grid-cols-12">
        <!-- Left Interactive 3D Office Showcase Panel -->
        <div class="relative hidden lg:flex lg:col-span-6 xl:col-span-7 flex-col justify-between overflow-hidden border-r border-charcoal-brown-800 bg-grey-olive-900 p-10">
            <div class="relative z-10 flex items-center justify-between">
                <x-brand-logo />
                <span class="rounded-full border border-spicy-paprika-500/35 bg-spicy-paprika-500/12 px-3 py-1 text-xs font-medium text-spicy-paprika-300">
                    7 Divisi • 7 AI Agent • 93 Tugas
                </span>
            </div>

            <!-- Interactive Mini 3D Office Canvas -->
            <div class="relative z-10 my-6 flex-1 min-h-[340px] rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-950 overflow-hidden">
                <canvas id="auth-mini-office-canvas" class="h-full w-full block"></canvas>
                <div class="pointer-events-none absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-charcoal-brown-800 bg-grey-olive-900/92 px-4 py-3 backdrop-blur-sm">
                    <div>
                        <p class="text-xs font-semibold text-pearl-beige-50">Kantor Virtual 3D Interaktif</p>
                        <p class="text-[11px] text-grey-olive-400">Masuk ke 7 ruangan divisi Digital Marketing dan beri instruksi dengan bahasa sehari-hari.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-400">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        7 Agent Siap
                    </span>
                </div>
            </div>

            <div class="relative z-10 grid grid-cols-3 gap-3">
                <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-3.5">
                    <p class="text-xs font-semibold text-pearl-beige-50">Mudah untuk Awam</p>
                    <p class="mt-1 text-[11px] text-grey-olive-400">Cukup klik tombol aksi seperti Buatkan Caption atau Evaluasi Proyek.</p>
                </div>
                <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-3.5">
                    <p class="text-xs font-semibold text-pearl-beige-50">Terukur 12 Minggu</p>
                    <p class="mt-1 text-[11px] text-grey-olive-400">Dilengkapi 93 tugas, KPI mingguan otomatis, dan kontrol anggaran.</p>
                </div>
                <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-3.5">
                    <p class="text-xs font-semibold text-pearl-beige-50">Kendali Penuh Pemilik</p>
                    <p class="mt-1 text-[11px] text-grey-olive-400">Publikasi, promo, dan budget selalu melewati Approval Center.</p>
                </div>
            </div>
        </div>

        <!-- Right Form Column -->
        <div class="flex flex-col justify-center px-6 py-10 sm:px-12 lg:col-span-6 xl:col-span-5">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <x-brand-logo />
                </div>

                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('status'))
                    <div class="mb-5 rounded-xl border border-spicy-paprika-500/35 bg-spicy-paprika-500/10 px-4 py-3 text-xs text-spicy-paprika-200">
                        {{ session('status') }}
                        @if(session('local_reset_url'))
                            <div class="mt-2 pt-2 border-t border-spicy-paprika-500/25">
                                <span class="block text-[11px] text-grey-olive-300 mb-1">Tautan reset (khusus lingkungan lokal):</span>
                                <a href="{{ session('local_reset_url') }}" class="font-semibold text-spicy-paprika-400 underline break-all">{{ session('local_reset_url') }}</a>
                            </div>
                        @endif
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();
        });
    </script>

    <!-- Lightweight Isometric 3D Office Preview on Auth Screen -->
    <script type="importmap">
        {
            "imports": {
                "three": "https://cdn.jsdelivr.net/npm/three@0.169.0/build/three.module.js"
            }
        }
    </script>
    <script type="module">
        import * as THREE from 'three';

        const canvas = document.getElementById('auth-mini-office-canvas');
        if (canvas && canvas.clientWidth > 0) {
            try {
                const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
                renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
                renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);

                const scene = new THREE.Scene();
                scene.background = new THREE.Color('#131311');

                const camera = new THREE.PerspectiveCamera(40, canvas.clientWidth / canvas.clientHeight, 0.1, 100);
                camera.position.set(14, 13, 14);
                camera.lookAt(0, 0, 0);

                scene.add(new THREE.AmbientLight(0xf5f4f0, 0.8));
                const dir = new THREE.DirectionalLight(0xf6f6ee, 1.15);
                dir.position.set(10, 18, 8);
                scene.add(dir);

                const warmFill = new THREE.DirectionalLight(0xe0561f, 0.35);
                warmFill.position.set(-10, 10, -8);
                scene.add(warmFill);

                const group = new THREE.Group();
                scene.add(group);

                // Floor base
                const floor = new THREE.Mesh(
                    new THREE.BoxGeometry(14, 0.4, 10),
                    new THREE.MeshStandardMaterial({ color: 0x1b1b18, roughness: 0.72 })
                );
                floor.position.y = -0.2;
                group.add(floor);
                group.add(new THREE.GridHelper(14, 14, 0x525247, 0x37372f));

                // 7 harmonious warm division pods
                const pods = [
                    { x: -4.5, z: -2.6, c: 0xe0561f },
                    { x: -1.5, z: -2.6, c: 0xa7a758 },
                    { x: 1.5, z: -2.6, c: 0xe7774b },
                    { x: 4.5, z: -2.6, c: 0x868646 },
                    { x: -3.2, z: 2.6, c: 0x998c66 },
                    { x: 0.0, z: 2.6, c: 0xb44418 },
                    { x: 3.2, z: 2.6, c: 0x8a8775 },
                ];

                const agents = [];
                pods.forEach((p, idx) => {
                    const pad = new THREE.Mesh(
                        new THREE.BoxGeometry(2.4, 0.08, 2.4),
                        new THREE.MeshStandardMaterial({ color: p.c, transparent: true, opacity: 0.28 })
                    );
                    pad.position.set(p.x, 0.05, p.z);
                    group.add(pad);

                    const desk = new THREE.Mesh(
                        new THREE.BoxGeometry(1.4, 0.55, 0.7),
                        new THREE.MeshStandardMaterial({ color: 0x3d3829 })
                    );
                    desk.position.set(p.x, 0.3, p.z - 0.35);
                    group.add(desk);

                    const monitor = new THREE.Mesh(
                        new THREE.BoxGeometry(0.6, 0.38, 0.06),
                        new THREE.MeshStandardMaterial({ color: p.c, emissive: p.c, emissiveIntensity: 0.45 })
                    );
                    monitor.position.set(p.x, 0.78, p.z - 0.4);
                    group.add(monitor);

                    const agent = new THREE.Group();
                    const body = new THREE.Mesh(
                        new THREE.CylinderGeometry(0.2, 0.26, 0.65, 8),
                        new THREE.MeshStandardMaterial({ color: p.c })
                    );
                    body.position.y = 0.55;
                    const head = new THREE.Mesh(
                        new THREE.SphereGeometry(0.2, 10, 10),
                        new THREE.MeshStandardMaterial({ color: 0xf5f4f0 })
                    );
                    head.position.y = 1.05;
                    agent.add(body, head);
                    agent.position.set(p.x, 0, p.z + 0.35);
                    agent.userData = { phase: idx * 0.9 };
                    group.add(agent);
                    agents.push(agent);
                });

                // Center meeting table
                const table = new THREE.Mesh(
                    new THREE.CylinderGeometry(1.1, 1.1, 0.55, 16),
                    new THREE.MeshStandardMaterial({ color: 0xb44418, roughness: 0.45 })
                );
                table.position.set(0, 0.3, 0);
                group.add(table);

                const clock = new THREE.Clock();
                function animate() {
                    requestAnimationFrame(animate);
                    const t = clock.getElapsedTime();
                    group.rotation.y = Math.sin(t * 0.18) * 0.25;
                    agents.forEach(a => {
                        a.position.y = Math.sin(t * 2.2 + a.userData.phase) * 0.05;
                    });
                    renderer.render(scene, camera);
                }
                animate();
            } catch (e) {
                // Silent fallback if WebGL disabled
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
