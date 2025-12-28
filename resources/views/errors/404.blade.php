<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page Not Found | Swipe Marketplace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .pulse-slow {
            animation: pulse-slow 2s ease-in-out infinite;
        }
        @keyframes pulse-slow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px) rotate(-5deg); }
            75% { transform: translateX(10px) rotate(5deg); }
        }
        .particle {
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
            animation: particle-fade 1s ease-out forwards;
        }
        @keyframes particle-fade {
            0% { opacity: 1; transform: scale(1); }
            100% { opacity: 0; transform: scale(0) translateY(-50px); }
        }
    </style>
</head>
<body class="min-h-screen bg-[#2C4251] antialiased overflow-hidden">
    <!-- Decorative background elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-[#B6C649]/20 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-[#D16666]/20 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-[600px] w-[600px] rounded-full bg-[#B6C649]/10 blur-3xl"></div>
    </div>

    <div class="relative flex min-h-screen flex-col items-center justify-center p-6" 
         x-data="{ 
            clicks: 0, 
            message: 'Oops! This page got lost...',
            messages: [
                'Oops! This page got lost...',
                'Still looking? It\\'s not here!',
                'You\\'re persistent, I like that!',
                'Maybe try the home page?',
                'Okay, this is getting awkward...',
                'Fine, I\\'ll dance for you! 💃',
                'You win! Here\\'s a cookie 🍪',
                'Seriously, go home already! 😄'
            ],
            isShaking: false,
            particles: [],
            createParticle(e) {
                const colors = ['#B6C649', '#D16666', '#fff'];
                for(let i = 0; i < 5; i++) {
                    const particle = {
                        id: Date.now() + i,
                        x: e.clientX + (Math.random() - 0.5) * 50,
                        y: e.clientY + (Math.random() - 0.5) * 50,
                        color: colors[Math.floor(Math.random() * colors.length)],
                        size: Math.random() * 10 + 5
                    };
                    this.particles.push(particle);
                    setTimeout(() => {
                        this.particles = this.particles.filter(p => p.id !== particle.id);
                    }, 1000);
                }
            },
            handleClick(e) {
                this.clicks++;
                this.isShaking = true;
                setTimeout(() => this.isShaking = false, 500);
                this.createParticle(e);
                if(this.clicks <= this.messages.length) {
                    this.message = this.messages[Math.min(this.clicks, this.messages.length - 1)];
                }
            }
         }">
        
        <!-- Particles -->
        <template x-for="particle in particles" :key="particle.id">
            <div class="particle" 
                 :style="`left: ${particle.x}px; top: ${particle.y}px; width: ${particle.size}px; height: ${particle.size}px; background: ${particle.color};`">
            </div>
        </template>

        <!-- Main content -->
        <div class="text-center max-w-lg mx-auto">
            <!-- Animated 404 -->
            <div class="floating mb-8 cursor-pointer select-none" 
                 :class="{ 'shake': isShaking }"
                 @click="handleClick($event)">
                <div class="relative inline-block">
                    <span class="text-[150px] md:text-[200px] font-black text-transparent bg-clip-text bg-gradient-to-br from-[#B6C649] via-[#D16666] to-[#B6C649] leading-none"
                          :class="{ 'animate-pulse': clicks >= 5 }">
                        404
                    </span>
                    <!-- Eyes that follow cursor -->
                    <div class="absolute top-1/3 left-1/4 w-4 h-4 bg-white rounded-full flex items-center justify-center"
                         x-data="{ 
                            eyeX: 0, 
                            eyeY: 0,
                            updateEye(e) {
                                const rect = $el.getBoundingClientRect();
                                const centerX = rect.left + rect.width / 2;
                                const centerY = rect.top + rect.height / 2;
                                const angle = Math.atan2(e.clientY - centerY, e.clientX - centerX);
                                this.eyeX = Math.cos(angle) * 3;
                                this.eyeY = Math.sin(angle) * 3;
                            }
                         }"
                         @mousemove.window="updateEye($event)">
                        <div class="w-2 h-2 bg-[#2C4251] rounded-full transition-transform duration-100"
                             :style="`transform: translate(${eyeX}px, ${eyeY}px)`"></div>
                    </div>
                    <div class="absolute top-1/3 right-1/4 w-4 h-4 bg-white rounded-full flex items-center justify-center"
                         x-data="{ 
                            eyeX: 0, 
                            eyeY: 0,
                            updateEye(e) {
                                const rect = $el.getBoundingClientRect();
                                const centerX = rect.left + rect.width / 2;
                                const centerY = rect.top + rect.height / 2;
                                const angle = Math.atan2(e.clientY - centerY, e.clientX - centerX);
                                this.eyeX = Math.cos(angle) * 3;
                                this.eyeY = Math.sin(angle) * 3;
                            }
                         }"
                         @mousemove.window="updateEye($event)">
                        <div class="w-2 h-2 bg-[#2C4251] rounded-full transition-transform duration-100"
                             :style="`transform: translate(${eyeX}px, ${eyeY}px)`"></div>
                    </div>
                </div>
            </div>

            <!-- Dynamic message -->
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-4 transition-all duration-300"
                x-text="message"
                :class="{ 'scale-110': isShaking }">
            </h1>

            <p class="text-white/70 mb-8 text-lg">
                The page you're looking for doesn't exist or has been moved.
                <span class="block mt-2 text-sm text-white/50">(Click the 404 for a surprise!)</span>
            </p>

            <!-- Click counter -->
            <div class="mb-8" x-show="clicks > 0" x-transition>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 text-white/80 text-sm">
                    <span>Clicks:</span>
                    <span class="font-bold text-[#B6C649]" x-text="clicks"></span>
                    <template x-if="clicks >= 7">
                        <span>🏆</span>
                    </template>
                </span>
            </div>

            <!-- Action buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/') }}" 
                   class="group inline-flex items-center justify-center gap-2 rounded-xl bg-[#B6C649] px-6 py-3.5 font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all duration-300 hover:scale-105 hover:shadow-xl hover:shadow-[#B6C649]/40">
                    <svg class="h-5 w-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Go Home
                </a>
                
                <a href="{{ url('/swipe') }}" 
                   class="group inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-6 py-3.5 font-semibold text-white ring-1 ring-white/20 transition-all duration-300 hover:bg-white/20 hover:scale-105">
                    <svg class="h-5 w-5 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Start Swiping
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="absolute bottom-6 text-center text-white/40 text-sm">
            <p>Lost? Don't worry, even the best explorers get lost sometimes.</p>
        </div>
    </div>
</body>
</html>
