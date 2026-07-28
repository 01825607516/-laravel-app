 <!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - HRM System</title>
    
    <!-- Laravel Asset Loader -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Advanced 3D Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #030611 0%, #0f172a 50%, #030611 100%);
            background-attachment: fixed;
            cursor: none;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Advanced Custom Cursor */
        .c-dot {
            position: fixed;
            width: 10px;
            height: 10px;
            background: linear-gradient(135deg, #06B6D4, #0EA5E9);
            border: 2.5px solid #fff;
            border-radius: 50%;
            pointer-events: none;
            z-index: 10000;
            transform: translate(-50%, -50%);
            box-shadow: 0 0 25px rgba(6, 182, 212, 1), 0 0 50px rgba(6, 182, 212, 0.6);
            transition: width 0.2s, height 0.2s, background 0.2s, transform 0.1s;
            filter: blur(0.3px);
        }

        .c-ring {
            position: fixed;
            width: 46px;
            height: 46px;
            border: 2.5px solid rgba(6, 182, 212, 0.9);
            background: rgba(6, 182, 212, 0.08);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            box-shadow: inset 0 0 20px rgba(6, 182, 212, 0.4), 0 0 40px rgba(6, 182, 212, 0.3);
            transition: width 0.3s, height 0.3s, border-color 0.3s, background-color 0.3s;
        }

        /* 3D Canvas Background */
        #three-viewport {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 1;
        }

        /* Enhanced Glassmorphism */
        .hyper-glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(35px) saturate(180%);
            -webkit-backdrop-filter: blur(35px) saturate(180%);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 40px 90px rgba(0, 0, 0, 0.7), inset 0 1px 3px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .hyper-glass::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1) 0%, transparent 100%);
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        /* 3D Tilt Effect Card */
        .feature-card3d {
            transform-style: preserve-3d;
            perspective: 1200px;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s ease, box-shadow 0.4s ease;
            position: relative;
        }

        .feature-card3d:hover {
            border-color: rgba(6, 182, 212, 0.8);
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.8), 0 0 60px rgba(6, 182, 212, 0.4);
            transform: translateZ(20px);
        }

        .feature-card3d:hover::before {
            opacity: 1;
        }

        /* Animated Text Gradient */
        .animated-text-grad {
            background: linear-gradient(90deg, #06B6D4, #0EA5E9, #6366F1, #8B5CF6, #06B6D4);
            background-size: 300% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: textFlow 6s linear infinite;
            display: inline-block;
        }

        @keyframes textFlow {
            0% { background-position: 0% center; }
            100% { background-position: 300% center; }
        }

        .floating-icon {
            animation: floatMotion 5s ease-in-out infinite alternate;
            filter: drop-shadow(0 0 15px rgba(6, 182, 212, 0.4));
        }

        @keyframes floatMotion {
            0% { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-12px) rotate(6deg); }
        }

        /* Scroll Progress Bar */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #06B6D4, #0EA5E9, #6366F1);
            width: 0%;
            z-index: 11000;
            box-shadow: 0 0 20px rgba(6, 182, 212, 0.8);
        }

        /* Navigation Bar */
        .nav-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(3, 6, 17, 0.5);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(6, 182, 212, 0.1);
            transition: all 0.3s ease;
        }

        .nav-bar.scrolled {
            background: rgba(3, 6, 17, 0.95);
            border-bottom: 1px solid rgba(6, 182, 212, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        /* Enhanced Button */
        .btn-cyber {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #06B6D4, #0EA5E9);
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-cyber::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.2) 50%, transparent 70%);
            transform: rotate(45deg);
            transition: all 0.5s ease;
        }

        .btn-cyber:hover::before {
            left: 100%;
            top: -100%;
        }

        .btn-cyber:hover {
            box-shadow: 0 0 30px rgba(6, 182, 212, 0.6);
            transform: translateY(-3px);
        }

        /* Section Animation */
        .section-reveal {
            opacity: 0;
            transform: translateY(50px) rotateX(-10deg);
        }

        .section-reveal.active {
            animation: sectionEnter 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @keyframes sectionEnter {
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        /* Hover Lift Effect */
        .hover-lift {
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), 
                        box-shadow 0.4s ease;
        }

        .hover-lift:hover {
            transform: translateY(-10px);
        }

        /* Background Grid */
        .grid-bg {
            position: fixed;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(6, 182, 212, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(6, 182, 212, 0.08) 1px, transparent 1px);
            background-size: 80px 80px;
            opacity: 0.3;
            pointer-events: none;
            z-index: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                background: linear-gradient(135deg, #030611 0%, #0a0e27 100%);
            }
        }
    </style>
</head>
<body class="text-slate-300 antialiased leading-8">

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress"></div>

    <!-- Grid Background -->
    <div class="grid-bg"></div>

    <!-- Advanced 3D Canvas -->
    <div id="three-viewport"></div>

    <!-- Custom Cursor -->
    <div class="c-dot" id="custom-dot"></div>
    <div class="c-ring" id="custom-ring"></div>

    <!-- Navigation Bar -->
    <nav class="nav-bar">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="font-bold text-lg bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">
                HRM<span class="text-white">Pro</span>
            </a>
            <div class="flex gap-4">
                <a href="/" class="text-sm text-slate-400 hover:text-cyan-400 transition-colors">Home</a>
                <a href="#mission" class="text-sm text-slate-400 hover:text-cyan-400 transition-colors">Mission</a>
                <a href="#vision" class="text-sm text-slate-400 hover:text-cyan-400 transition-colors">Vision</a>
                <a href="#team" class="text-sm text-slate-400 hover:text-cyan-400 transition-colors">Team</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 py-24 relative z-10">
        
        <!-- Back Button with Advanced Animation -->
        <a href="/" class="inline-flex items-center text-sm font-semibold text-cyan-400 hover:text-cyan-300 transition-all duration-300 group mb-12 hover-lift">
            <span class="transform group-hover:-translate-x-2 transition-transform duration-300 mr-2 text-lg">←</span>
            <span>Back to Home</span>
            <span class="ml-2 text-xs bg-cyan-500/20 text-cyan-300 px-2 py-1 rounded border border-cyan-500/50">ESC</span>
        </a>

        <!-- Header Section -->
        <div class="mb-20 section-reveal">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                Who We Are
            </span>
            <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mt-4 mb-8 leading-tight">
                About Our <span class="animated-text-grad">Company</span>
            </h1>
            <p class="text-xl text-slate-400 max-w-3xl leading-relaxed">
                We are dedicated to providing the best workforce management solution to streamline your HR operations and empower your team to succeed.
            </p>
        </div>

        <!-- Mission & Vision Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20 section-reveal" style="animation-delay: 0.1s;">
            
            <!-- Mission Card -->
            <div class="group relative" id="mission">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                <div class="relative p-10 rounded-2xl hyper-glass feature-card3d cursor-pointer border border-white/5 hover-lift" data-spotlight data-tilt>
                    <div class="absolute top-0 right-0 w-40 h-40 bg-cyan-500/10 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-500"></div>
                    
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-cyan-500/15 text-cyan-400 flex items-center justify-center rounded-xl mb-6 text-3xl border border-cyan-500/30 shadow-lg floating-icon">
                            🎯
                        </div>
                        <h2 class="text-2xl font-bold mb-4 text-white transition-colors duration-300 group-hover:text-cyan-300">Our Mission</h2>
                        <p class="text-slate-400 leading-relaxed text-sm">
                            To empower businesses by automating HR workflows, reducing administrative overhead, and improving employee engagement through innovative technology and seamless integration.
                        </p>
                        <div class="mt-6 pt-6 border-t border-cyan-500/10">
                            <p class="text-xs text-cyan-400 font-semibold uppercase tracking-wider">Focus Areas</p>
                            <div class="flex flex-wrap gap-2 mt-3">
                                <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/30 text-cyan-300 rounded-full text-xs">Automation</span>
                                <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/30 text-cyan-300 rounded-full text-xs">Engagement</span>
                                <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/30 text-cyan-300 rounded-full text-xs">Integration</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vision Card -->
            <div class="group relative" id="vision">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                <div class="relative p-10 rounded-2xl hyper-glass feature-card3d cursor-pointer border border-white/5 hover-lift" data-spotlight data-tilt>
                    <div class="absolute top-0 right-0 w-40 h-40 bg-purple-500/10 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-500"></div>
                    
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-purple-500/15 text-purple-400 flex items-center justify-center rounded-xl mb-6 text-3xl border border-purple-500/30 shadow-lg floating-icon" style="animation-delay: 0.5s;">
                            👁️
                        </div>
                        <h2 class="text-2xl font-bold mb-4 text-white transition-colors duration-300 group-hover:text-purple-300">Our Vision</h2>
                        <p class="text-slate-400 leading-relaxed text-sm">
                            To become the global standard for smart employee management, making workplace operations seamless and transparent while fostering a culture of excellence and continuous improvement.
                        </p>
                        <div class="mt-6 pt-6 border-t border-purple-500/10">
                            <p class="text-xs text-purple-400 font-semibold uppercase tracking-wider">Strategic Goals</p>
                            <div class="flex flex-wrap gap-2 mt-3">
                                <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/30 text-purple-300 rounded-full text-xs">Global Reach</span>
                                <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/30 text-purple-300 rounded-full text-xs">Innovation</span>
                                <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/30 text-purple-300 rounded-full text-xs">Excellence</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Values Section -->
        <div class="mb-20 section-reveal" style="animation-delay: 0.2s;" id="team">
            <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                Core Values
            </span>
            <h2 class="text-4xl font-extrabold text-white tracking-tight mt-4 mb-8">
                What We <span class="text-transparent bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text">Believe In</span>
            </h2>
        </div>

        <!-- Values Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-20 section-reveal" style="animation-delay: 0.3s;">
            
            <!-- Value 1 -->
            <div class="group relative hover-lift">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl blur opacity-0 group-hover:opacity-75 transition duration-500"></div>
                <div class="relative p-6 rounded-xl hyper-glass border border-white/5 group-hover:border-emerald-500/50 transition-colors">
                    <div class="text-4xl mb-4">💡</div>
                    <h3 class="text-lg font-bold text-white mb-2">Innovation</h3>
                    <p class="text-sm text-slate-400">Constantly pushing boundaries with cutting-edge technology</p>
                </div>
            </div>

            <!-- Value 2 -->
            <div class="group relative hover-lift">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-xl blur opacity-0 group-hover:opacity-75 transition duration-500"></div>
                <div class="relative p-6 rounded-xl hyper-glass border border-white/5 group-hover:border-cyan-500/50 transition-colors">
                    <div class="text-4xl mb-4">🤝</div>
                    <h3 class="text-lg font-bold text-white mb-2">Collaboration</h3>
                    <p class="text-sm text-slate-400">Working together with our clients and partners</p>
                </div>
            </div>

            <!-- Value 3 -->
            <div class="group relative hover-lift">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-rose-500 to-pink-500 rounded-xl blur opacity-0 group-hover:opacity-75 transition duration-500"></div>
                <div class="relative p-6 rounded-xl hyper-glass border border-white/5 group-hover:border-rose-500/50 transition-colors">
                    <div class="text-4xl mb-4">✨</div>
                    <h3 class="text-lg font-bold text-white mb-2">Excellence</h3>
                    <p class="text-sm text-slate-400">Delivering the highest quality in everything we do</p>
                </div>
            </div>

        </div>

        <!-- CTA Section -->
        <div class="relative group section-reveal" style="animation-delay: 0.4s;">
            <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 via-blue-500 to-indigo-500 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-1000"></div>
            <div class="relative bg-slate-900/50 backdrop-blur-xl border border-cyan-500/30 rounded-2xl p-12 text-center">
                <h3 class="text-3xl font-bold text-white mb-4">Ready to Transform Your HR?</h3>
                <p class="text-slate-400 mb-8 max-w-xl mx-auto">Join hundreds of companies already using HRMPro to streamline their workforce management.</p>
                <div class="flex gap-4 justify-center">
                    <button class="btn-cyber text-white">Get Started Today</button>
                    <button class="px-6 py-3 border border-cyan-500/50 text-cyan-400 rounded-lg font-semibold hover:bg-cyan-500/10 transition-all">Learn More</button>
                </div>
            </div>
        </div>

    </div>

    <!-- Advanced 3D and Animation Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // ==================== THREE.JS 3D BACKGROUND ====================
        let scene, camera, renderer, particles = [];

        function initThreeJS() {
            const container = document.getElementById('three-viewport');
            const width = window.innerWidth;
            const height = window.innerHeight;

            scene = new THREE.Scene();
            camera = new THREE.PerspectiveCamera(75, width / height, 0.1, 1000);
            camera.position.z = 60;

            renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
            renderer.setSize(width, height);
            renderer.setClearColor(0x000000, 0);
            container.appendChild(renderer.domElement);

            // Lighting
            const pointLight = new THREE.PointLight(0x06b6d4, 1.5);
            pointLight.position.set(100, 100, 100);
            scene.add(pointLight);

            const ambientLight = new THREE.AmbientLight(0xffffff, 0.15);
            scene.add(ambientLight);

            // Create Particles
            createParticles();

            function animate() {
                requestAnimationFrame(animate);

                particles.forEach((particle, index) => {
                    particle.position.x += particle.velocity.x;
                    particle.position.y += particle.velocity.y;
                    particle.position.z += particle.velocity.z;

                    if (Math.abs(particle.position.x) > 150) particle.velocity.x *= -1;
                    if (Math.abs(particle.position.y) > 150) particle.velocity.y *= -1;
                    if (Math.abs(particle.position.z) > 100) particle.velocity.z *= -1;

                    particle.rotation.x += 0.001;
                    particle.rotation.y += 0.001;
                });

                renderer.render(scene, camera);
            }

            animate();

            window.addEventListener('resize', () => {
                const newWidth = window.innerWidth;
                const newHeight = window.innerHeight;
                camera.aspect = newWidth / newHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(newWidth, newHeight);
            });
        }

        function createParticles() {
            const geometry = new THREE.OctahedronGeometry(1.5, 2);
            const colors = [0x06b6d4, 0x0ea5e9, 0x6366f1, 0x8b5cf6, 0xa855f7];

            for (let i = 0; i < 6; i++) {
                const material = new THREE.MeshPhongMaterial({
                    color: colors[i % colors.length],
                    emissive: colors[i % colors.length],
                    emissiveIntensity: 0.4,
                    wireframe: true
                });

                const mesh = new THREE.Mesh(geometry, material);
                mesh.position.set(
                    (Math.random() - 0.5) * 150,
                    (Math.random() - 0.5) * 150,
                    (Math.random() - 0.5) * 80
                );

                mesh.velocity = {
                    x: (Math.random() - 0.5) * 0.3,
                    y: (Math.random() - 0.5) * 0.3,
                    z: (Math.random() - 0.5) * 0.3
                };

                scene.add(mesh);
                particles.push(mesh);
            }
        }

        // ==================== SCROLL PROGRESS BAR ====================
        window.addEventListener('scroll', () => {
            const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = window.scrollY / scrollHeight * 100;
            document.querySelector('.scroll-progress').style.width = scrolled + '%';

            // Nav bar effect
            const nav = document.querySelector('.nav-bar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // ==================== ADVANCED CURSOR TRACKING ====================
        const dot = document.getElementById('custom-dot');
        const ring = document.getElementById('custom-ring');
        let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            dot.style.left = mouseX + 'px';
            dot.style.top = mouseY + 'px';
        });

        function animateCursorRing() {
            ringX += (mouseX - ringX) * 0.12;
            ringY += (mouseY - ringY) * 0.12;
            ring.style.left = ringX + 'px';
            ring.style.top = ringY + 'px';
            requestAnimationFrame(animateCursorRing);
        }
        animateCursorRing();

        // Cursor Hover Effects
        document.querySelectorAll('a, button, [data-spotlight], .btn-cyber').forEach(el => {
            el.addEventListener('mouseenter', () => {
                dot.style.transform = 'translate(-50%, -50%) scale(2.8)';
                dot.style.backgroundColor = '#fff';
                ring.style.width = '100px';
                ring.style.height = '100px';
                ring.style.borderColor = 'rgba(6, 182, 212, 1)';
                ring.style.backgroundColor = 'rgba(6, 182, 212, 0.15)';
                ring.style.boxShadow = 'inset 0 0 25px rgba(6, 182, 212, 0.6), 0 0 60px rgba(6, 182, 212, 0.4)';
            });
            el.addEventListener('mouseleave', () => {
                dot.style.transform = 'translate(-50%, -50%) scale(1)';
                dot.style.backgroundColor = 'linear-gradient(135deg, #06B6D4, #0EA5E9)';
                ring.style.width = '46px';
                ring.style.height = '46px';
                ring.style.borderColor = 'rgba(6, 182, 212, 0.9)';
                ring.style.backgroundColor = 'rgba(6, 182, 212, 0.08)';
            });
        });

        // ==================== SPOTLIGHT & TILT EFFECT ====================
        document.querySelectorAll('[data-spotlight]').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                card.style.background = `radial-gradient(600px circle at ${x}px ${y}px, rgba(6, 182, 212, 0.15), rgba(255, 255, 255, 0.03) 45%)`;

                const cardWidth = rect.width;
                const cardHeight = rect.height;
                const rotateX = ((y - (cardHeight / 2)) / (cardHeight / 2)) * -12;
                const rotateY = ((x - (cardWidth / 2)) / (cardWidth / 2)) * 12;

                card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.03)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.background = 'rgba(255, 255, 255, 0.03)';
                card.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
            });
        });

        // ==================== SECTION REVEAL ON SCROLL ====================
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.section-reveal').forEach(section => {
            observer.observe(section);
        });

        // ==================== VANILLA TILT INITIALIZATION ====================
        VanillaTilt.init(document.querySelectorAll(".feature-card3d"), {
            max: 10,
            speed: 500,
            glare: true,
            "max-glare": 0.15,
            scale: 1.08
        });

        // ==================== KEYBOARD SHORTCUTS ====================
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                window.location.href = '/';
            }
        });

        // Initialize Three.js on load
        window.addEventListener('load', () => {
            initThreeJS();
        });
    </script>
</body>
</html>
