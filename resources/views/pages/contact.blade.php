 <!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - HRM System</title>
    
    <!-- লারাভেল এসেট লোডার (অক্ষত) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- প্রিমিয়াম ৩D মোশন ও নিয়ন লাইব্রেরি -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #030611;
            cursor: none; /* কাস্টম মাউস পয়েন্টার */
            overflow-x: hidden;
        }

        /* 🌟 কাস্টম কার্সর নোডস 🌟 */
        .c-dot {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #06B6D4;
            border: 2px solid #fff;
            border-radius: 50%;
            pointer-events: none;
            z-index: 10000;
            transform: translate(-50%, -50%);
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.8);
            transition: width 0.2s, height 0.2s, background-color 0.2s, transform 0.1s;
        }
        .c-ring {
            position: fixed;
            width: 46px;
            height: 46px;
            border: 2px solid rgba(6, 182, 212, 0.7);
            background: rgba(6, 182, 212, 0.03);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: width 0.3s, height 0.3s, border-color 0.3s, background-color 0.3s;
        }

        /* হাইপার গ্লাস মরফিজম */
        .hyper-glass {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.5), inset 0 1px 2px rgba(255, 255, 255, 0.15);
        }

        /* ৩D কার্ড টিল্ট */
        .feature-card3d {
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s ease, box-shadow 0.4s ease;
        }
        .feature-card3d:hover {
            border-color: rgba(6, 182, 212, 0.5);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6), 0 0 40px rgba(6, 182, 212, 0.2);
        }

        /* গ্রেডিয়েন্ট টেক্সট */
        .animated-text-grad {
            background: linear-gradient(90deg, #06B6D4, #0EA5E9, #6366F1, #06B6D4);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: textFlow 4s linear infinite;
            display: inline-block;
        }
        @keyframes textFlow {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        /* বাটন হোভার শাইন */
        .shine-btn {
            position: relative;
            overflow: hidden;
        }
        .shine-btn::before {
            content: ''; position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: skewX(-20deg);
        }
        .shine-btn:hover::before { left: 200%; transition: left 0.6s ease-in-out; }
    </style>
</head>
<body class="text-slate-300 antialiased leading-8 bg-[#030611]">

    <!-- কাস্টম মাউস কার্সর নোডস -->
    <div class="c-dot" id="custom-dot"></div>
    <div class="c-ring" id="custom-ring"></div>

    <!-- অ্যাম্বিয়েন্ট গ্লো ব্যাকগ্রাউন্ড -->
    <div class="fixed top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-cyan-500/5 blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-indigo-500/5 blur-[120px] pointer-events-none z-0"></div>

    <div class="max-w-4xl mx-auto px-4 py-16 relative z-10">
        <!-- ব্যাক টু হোম লিঙ্ক -->
        <a href="/" class="inline-flex items-center text-sm font-semibold text-cyan-400 hover:text-cyan-300 transition-colors duration-300 group mb-10">
            <span class="transform group-hover:-translate-x-1.5 transition-transform duration-300 mr-2">&larr;</span> Back to Home
        </a>
        
        <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mt-2 mb-12 text-center md:text-left">
            Contact <span class="animated-text-grad">Us</span>
        </h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- ফর্ম সেকশন (৩D টিল্টিং গ্লাস কার্ড) -->
            <div class="p-8 rounded-2xl hyper-glass feature-card3d border border-white/5" data-spotlight data-tilt>
                <!-- অ্যাকশন, মেথড এবং লজিক একদম আগের মতোই অপরিবর্তিত -->
                <form action="#" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Name</label>
                        <input type="text" placeholder="Your Name" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all duration-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Email</label>
                        <input type="email" placeholder="yourname@example.com" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all duration-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Message</label>
                        <textarea rows="4" placeholder="Your message details..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all duration-300 resize-none"></textarea>
                    </div>
                    <!-- টাইপ এবং স্ট্রাকচার অপরিবর্তিত রাখা হয়েছে -->
                    <button type="button" class="shine-btn w-full bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-[0_0_25px_rgba(6,182,212,0.4)] transition-all duration-300">
                        Send Message
                    </button>
                </form>
            </div>
            
            <!-- ইনফরমেশন ও ম্যাপ সেকশন -->
            <div class="space-y-8 flex flex-col justify-between">
                <div class="space-y-8">
                    <!-- অফিস লোকেশন -->
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-cyan-500/10 text-cyan-400 flex items-center justify-center rounded-xl border border-white/10 shadow-sm shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-white uppercase tracking-wider mb-1">Our Office</h3>
                            <p class="text-slate-400 text-sm leading-relaxed">123 Business Avenue, Tech City, NY 10001</p>
                        </div>
                    </div>
                    
                    <!-- সোশ্যাল লিংকসমূহ -->
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-indigo-500/10 text-indigo-400 flex items-center justify-center rounded-xl border border-white/10 shadow-sm shrink-0">
                            <i class="fa-solid fa-share-nodes"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-white uppercase tracking-wider mb-2">Social Links</h3>
                            <div class="flex space-x-6">
                                <a href="#" class="text-sm font-semibold text-slate-400 hover:text-cyan-400 transition-colors duration-300 flex items-center">
                                    <i class="fa-brands fa-linkedin mr-1.5 text-base"></i> LinkedIn
                                </a>
                                <a href="#" class="text-sm font-semibold text-slate-400 hover:text-cyan-400 transition-colors duration-300 flex items-center">
                                    <i class="fa-brands fa-twitter mr-1.5 text-base"></i> Twitter
                                </a>
                                <a href="#" class="text-sm font-semibold text-slate-400 hover:text-cyan-400 transition-colors duration-300 flex items-center">
                                    <i class="fa-brands fa-facebook mr-1.5 text-base"></i> Facebook
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- গুগল ম্যাপ প্লেসহোল্ডার (নিয়ন স্টাইল) -->
                <div class="w-full h-48 hyper-glass border border-white/5 rounded-2xl flex flex-col items-center justify-center text-slate-500 cursor-pointer group hover:border-cyan-500/30 transition-colors duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(6,182,212,0.05),transparent_60%)]"></div>
                    <i class="fa-solid fa-map-location-dot text-3xl text-cyan-400/40 mb-2 group-hover:scale-110 transition-transform duration-300"></i>
                    <span class="text-[10px] font-mono tracking-widest uppercase text-cyan-400/60">[ Google Map Place Holder ]</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ৩D টিল্ট স্ক্রিপ্ট লাইব্রেরি -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>
    
    <script>
        // কার্সর ট্র্যাক মেকানিজম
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
            ringX += (mouseX - ringX) * 0.15;
            ringY += (mouseY - ringY) * 0.15;
            ring.style.left = ringX + 'px';
            ring.style.top = ringY + 'px';
            requestAnimationFrame(animateCursorRing);
        }
        animateCursorRing();

        // হোভার ইন্টারেকশন
        document.querySelectorAll('a, button, [data-spotlight], input, textarea').forEach(el => {
            el.addEventListener('mouseenter', () => {
                dot.style.transform = 'translate(-50%, -50%) scale(2)';
                dot.style.backgroundColor = '#fff';
                ring.style.width = '64px'; ring.style.height = '64px';
                ring.style.borderColor = 'rgba(6, 182, 212, 1)';
                ring.style.backgroundColor = 'rgba(6, 182, 212, 0.1)';
            });
            el.addEventListener('mouseleave', () => {
                dot.style.transform = 'translate(-50%, -50%) scale(1)';
                dot.style.backgroundColor = '#06B6D4';
                ring.style.width = '46px'; ring.style.height = '46px';
                ring.style.borderColor = 'rgba(6, 182, 212, 0.7)';
                ring.style.backgroundColor = 'rgba(6, 182, 212, 0.03)';
            });
        });

        // ৩D লাইটিং স্পটলাইট ও টিল্ট রেন্ডার
        document.querySelectorAll('[data-spotlight]').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                card.style.background = `radial-gradient(600px circle at ${x}px ${y}px, rgba(6, 182, 212, 0.12), transparent 45%)`;
                
                const cardWidth = rect.width;
                const cardHeight = rect.height;
                const rotateX = ((y - (cardHeight / 2)) / (cardHeight / 2)) * -6;
                const rotateY = ((x - (cardWidth / 2)) / (cardWidth / 2)) * 6;
                
                card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.01)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.background = 'rgba(255, 255, 255, 0.02)';
                card.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
            });
        });

        // ভ্যানিলা টিল্ট সচল করা
        VanillaTilt.init(document.querySelectorAll(".feature-card3d"), {
            max: 6,
            speed: 400,
            glare: true,
            "max-glare": 0.1,
        });
    </script>
</body>
</html>