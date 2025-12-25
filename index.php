<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONVERGE | Modern University Club Management</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --bg-deep: #0B0F1A;
            --surface: #161B2B;
            --indigo: #6366F1;
            --cyan: #06B6D4;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-deep);
            color: #F1F5F9;
            scroll-behavior: smooth;
        }

        .hero-bg {
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.08) 0%, transparent 25%),
                radial-gradient(circle at 90% 80%, rgba(6, 182, 212, 0.08) 0%, transparent 25%);
        }

        .glass-nav {
            background: rgba(11, 15, 26, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .card-gradient {
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-gradient:hover {
            border-color: rgba(99, 102, 241, 0.4);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -20px rgba(0, 0, 0, 0.7);
        }

        .text-gradient {
            background: linear-gradient(135deg, #6366F1 0%, #06B6D4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
            transition: 0.3s;
        }

        .btn-primary:hover {
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
            filter: brightness(1.1);
            transform: scale(1.02);
        }

        /* Team Modal Styles */
        #teamModal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 100;
            background: rgba(11, 15, 26, 0.95);
            backdrop-filter: blur(15px);
            overflow-y: auto;
        }

        .team-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 30px 20px;
            border-radius: 32px;
            text-align: center;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 280px; 
        }
        
        .team-card:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-8px);
            border-color: var(--indigo);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 20px;
            object-fit: cover;
            border: 4px solid var(--indigo);
            padding: 3px;
            background: var(--surface);
            transition: transform 0.3s ease;
        }

        .team-card:hover .team-img {
            transform: scale(1.05);
            border-color: var(--cyan);
        }

        /* Hide scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: #2D3748; border-radius: 10px; }
    </style>
</head>
<body class="hero-bg">

<div id="teamModal" class="flex items-center justify-center p-6">
    <div class="relative w-full max-w-6xl animate__animated animate__zoomIn my-auto pt-10 pb-20">
        <button onclick="toggleTeam()" class="absolute top-0 right-0 md:-top-5 md:-right-5 text-white hover:text-indigo-400 transition flex items-center gap-2 font-bold bg-white/10 px-5 py-2.5 rounded-full backdrop-blur-md border border-white/10 z-50">
            Close <i data-lucide="x-circle"></i>
        </button>
        
        <div class="text-center mb-16">
            <h2 class="text-5xl font-extrabold text-white">Project <span class="text-gradient">Team</span></h2>
            <p class="text-slate-400 mt-3 text-lg">The architects behind CONVERGE</p>
        </div>

        <div class="space-y-16">
            
            <div>
                <div class="flex items-center justify-center gap-4 mb-8 opacity-80">
                    <div class="h-[1px] bg-gradient-to-r from-transparent to-indigo-500 w-24"></div>
                    <h3 class="text-indigo-400 font-bold uppercase tracking-widest text-sm">Front-end & Database</h3>
                    <div class="h-[1px] bg-gradient-to-l from-transparent to-indigo-500 w-24"></div>
                </div>

                <div class="flex flex-wrap justify-center gap-6">
                    <div class="team-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                        <img src="Safy.jpg" onerror="this.src='https://ui-avatars.com/api/?name=Iqbal+Hossain&background=6366f1&color=fff&size=200'" class="team-img" alt="Iqbal Hossain">
                        <h4 class="font-bold text-white text-xl">Iqbal Hossain Safy</h4>
                        <p class="text-sm text-indigo-400 font-bold uppercase tracking-wider mt-2">Front-end Lead</p>
                        <span class="inline-block mt-3 text-[10px] bg-red-500/20 text-red-400 px-3 py-1 rounded-full border border-red-500/30 font-bold uppercase tracking-widest hover:bg-red-500/30 transition cursor-default">Final Boss</span>
                    </div>

                    <div class="team-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <img src="Taki.jpg" onerror="this.src='https://ui-avatars.com/api/?name=Taki+Tasin&background=6366f1&color=fff&size=200'" class="team-img" alt="Md. Taki Nuaeser Tasin">
                        <h4 class="font-bold text-white text-xl leading-tight">Md. Taki Nuaeser Tasin</h4>
                        <p class="text-sm text-indigo-400 font-bold uppercase tracking-wider mt-2">Front-end Developer</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-center gap-4 mb-8 opacity-80">
                    <div class="h-[1px] bg-gradient-to-r from-transparent to-pink-500 w-24"></div>
                    <h3 class="text-pink-400 font-bold uppercase tracking-widest text-sm">Back-end Developers</h3>
                    <div class="h-[1px] bg-gradient-to-l from-transparent to-pink-500 w-24"></div>
                </div>

                <div class="flex flex-wrap justify-center gap-6">
                    <div class="team-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                        <img src="safa.jfif" onerror="this.src='https://ui-avatars.com/api/?name=Fairuj+Saima&background=ec4899&color=fff&size=200'" class="team-img" alt="Fairuj Saima">
                        <h4 class="font-bold text-white text-xl">Fairuj Saima</h4>
                        <p class="text-sm text-pink-400 font-bold uppercase tracking-wider mt-2">Back-end Developer</p>
                    </div>

                    <div class="team-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                        <img src="Aysha.jpg" onerror="this.src='https://ui-avatars.com/api/?name=Ayasha+Naima&background=ec4899&color=fff&size=200'" class="team-img" alt="Ayasha Naima Chowdhury">
                        <h4 class="font-bold text-white text-xl leading-tight">Ayasha Naima Chowdhury</h4>
                        <p class="text-sm text-pink-400 font-bold uppercase tracking-wider mt-2">Back-end Developer</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-center gap-4 mb-8 opacity-80">
                    <div class="h-[1px] bg-gradient-to-r from-transparent to-cyan-500 w-24"></div>
                    <h3 class="text-cyan-400 font-bold uppercase tracking-widest text-sm">Project Manager</h3>
                    <div class="h-[1px] bg-gradient-to-l from-transparent to-cyan-500 w-24"></div>
                </div>
                
                <div class="flex flex-wrap justify-center gap-6">
                    <div class="team-card animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                        <img src="nabil.jpg" onerror="this.src='https://ui-avatars.com/api/?name=Nafis+Saker&background=06B6D4&color=fff&size=200'" class="team-img" alt="MD. Nafis Mahamud Saker">
                        <h4 class="font-bold text-white text-xl leading-tight">MD. Nafis Mahamud Saker</h4>
                        <p class="text-sm text-cyan-400 font-bold uppercase tracking-wider mt-2">Project Manager</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<nav class="fixed w-full z-50 glass-nav py-4 px-6 md:px-12 flex justify-between items-center">
    <div class="flex items-center gap-2">
        <div class="w-10 h-10 btn-primary rounded-xl flex items-center justify-center">
            <i data-lucide="layers" class="text-white w-6 h-6"></i>
        </div>
        <span class="text-2xl font-extrabold tracking-tighter text-white">CONVERGE</span>
    </div>
    <div class="hidden md:flex gap-8 text-sm font-semibold text-slate-400">
        <a href="#about" class="hover:text-white transition">About</a>
        <a href="#features" class="hover:text-white transition">Features</a>
        <button onclick="toggleTeam()" class="hover:text-white transition">Our Team</button>
    </div>
    <div class="flex items-center gap-6">
        <a href="login.php" class="text-sm font-bold text-slate-300 hover:text-white transition">Log in</a>
        <a href="register.php" class="btn-primary text-white text-sm px-6 py-2.5 rounded-full font-bold">
            Get Started
        </a>
    </div>
</nav>

<header class="pt-48 pb-20 px-6 max-w-7xl mx-auto text-center relative overflow-hidden">
    <div class="animate__animated animate__fadeInUp">
        <span class="inline-block bg-indigo-500/10 text-indigo-400 text-xs font-bold px-4 py-2 rounded-full uppercase tracking-widest border border-indigo-500/20 mb-8">
            Next-Gen University Management
        </span>
        <h1 class="text-5xl md:text-8xl font-extrabold text-white leading-tight tracking-tighter">
            Unite your club. <br> 
            <span class="text-gradient">Lead the future.</span>
        </h1>
        <p class="mt-8 text-slate-400 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
            CONVERGE is a powerful role-based ecosystem designed to eliminate paperwork and unify communication across your entire university organization.
        </p>
        <div class="mt-12 flex flex-col md:flex-row gap-4 justify-center">
            <a href="#features" class="btn-primary px-10 py-4 rounded-2xl font-bold flex items-center justify-center gap-2 text-white">
                Explore Platform <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </a>
            <button onclick="toggleTeam()" class="bg-white/5 hover:bg-white/10 px-10 py-4 rounded-2xl font-bold transition border border-white/10 backdrop-blur-sm">
                Meet Developers
            </button>
        </div>
    </div>
</header>

<section id="about" class="max-w-7xl mx-auto px-6 py-32 border-t border-white/5">
    <div class="flex flex-col md:flex-row items-center gap-20">
        <div class="md:w-1/2 text-left">
            <h2 class="text-4xl font-extrabold mb-8 leading-tight">Designed for every <br><span class="text-gradient">Club Persona.</span></h2>
            <p class="text-slate-400 text-lg leading-relaxed mb-10">
                Management shouldn't be a chore. We built specialized dashboards for different levels of responsibility, ensuring everyone has the tools they need.
            </p>
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <div class="bg-indigo-500/20 p-3 rounded-2xl"><i data-lucide="shield-check" class="text-indigo-400 w-5 h-5"></i></div>
                    <span class="font-bold text-slate-200">Granular Access Control (RBAC)</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-cyan-500/20 p-3 rounded-2xl"><i data-lucide="zap" class="text-cyan-400 w-5 h-5"></i></div>
                    <span class="font-bold text-slate-200">Real-time Dashboard Analytics</span>
                </div>
            </div>
        </div>

        <div class="md:w-1/2 grid grid-cols-2 gap-4">
            <div class="card-gradient p-8 rounded-[32px] mt-12 animate__animated animate__fadeInUp">
                <i data-lucide="crown" class="text-amber-400 mb-4"></i>
                <h4 class="font-bold text-white">Super Admin</h4>
                <p class="text-xs text-slate-500 mt-2">Full system governance & activity audit logs.</p>
            </div>
            <div class="card-gradient p-8 rounded-[32px] animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <i data-lucide="calendar" class="text-indigo-400 mb-4"></i>
                <h4 class="font-bold text-white">Event Lead</h4>
                <p class="text-xs text-slate-500 mt-2">Room booking & attendee management engine.</p>
            </div>
            <div class="card-gradient p-8 rounded-[32px] animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <i data-lucide="users" class="text-cyan-400 mb-4"></i>
                <h4 class="font-bold text-white">Member Mgr</h4>
                <p class="text-xs text-slate-500 mt-2">Bulk CSV imports & member directory control.</p>
            </div>
            <div class="card-gradient p-8 rounded-[32px] mt-[-30px] animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <i data-lucide="graduation-cap" class="text-emerald-400 mb-4"></i>
                <h4 class="font-bold text-white">Member</h4>
                <p class="text-xs text-slate-500 mt-2">Digital profiles & event participation history.</p>
            </div>
        </div>
    </div>
</section>

<section id="features" class="max-w-7xl mx-auto px-6 py-24 bg-white/[0.02] rounded-[48px] border border-white/5 mb-24">
    <div class="text-center mb-20">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-6">Built for <span class="text-gradient">Performance.</span></h2>
        <p class="text-slate-400 max-w-2xl mx-auto text-lg">Replacing legacy spreadsheets with a modern, high-speed management engine.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 md:grid-rows-2 gap-6 md:h-[650px]">
        <div class="md:col-span-2 md:row-span-2 card-gradient p-12 rounded-[40px] flex flex-col justify-end relative overflow-hidden group">
            <div class="absolute top-10 right-10 opacity-5 group-hover:opacity-10 transition-opacity">
                <i data-lucide="database" class="w-64 h-64"></i>
            </div>
            <i data-lucide="lock" class="text-indigo-400 w-12 h-12 mb-8"></i>
            <h3 class="text-3xl font-extrabold mb-6">Secure by Design</h3>
            <p class="text-slate-400 text-lg leading-relaxed">
                State-of-the-art security features including Bcrypt password hashing, CSRF protection, and SQL injection prevention. Your data is your own.
            </p>
        </div>

        <div class="md:col-span-2 card-gradient p-10 rounded-[40px] flex items-center gap-10">
            <div class="bg-cyan-500/10 p-5 rounded-3xl">
                <i data-lucide="message-circle" class="text-cyan-400 w-10 h-10"></i>
            </div>
            <div>
                <h3 class="text-2xl font-bold mb-3">Messaging System</h3>
                <p class="text-slate-400">Broadcast updates and manage internal club inquiries without leaving the platform.</p>
            </div>
        </div>

        <div class="card-gradient p-10 rounded-[40px]">
            <i data-lucide="file-up" class="text-amber-400 w-10 h-10 mb-6"></i>
            <h3 class="text-xl font-bold mb-3">Bulk CSV</h3>
            <p class="text-slate-500 text-sm font-medium leading-relaxed">Onboard thousands of student accounts in seconds with our smart importer.</p>
        </div>

        <div class="card-gradient p-10 rounded-[40px]">
            <i data-lucide="activity" class="text-pink-400 w-10 h-10 mb-6"></i>
            <h3 class="text-xl font-bold mb-3">Audit Logs</h3>
            <p class="text-slate-500 text-sm font-medium leading-relaxed">Maintain full transparency with live activity tracking and system logs.</p>
        </div>
    </div>
</section>

<footer class="py-20 text-center border-t border-white/5 bg-black/20">
    <div class="mb-8 flex justify-center gap-2 items-center">
        <div class="w-8 h-8 btn-primary rounded-lg flex items-center justify-center">
            <i data-lucide="layers" class="text-white w-4 h-4"></i>
        </div>
        <span class="text-xl font-bold text-white tracking-tighter">CONVERGE</span>
    </div>
    <p class="text-slate-500 text-sm font-medium mb-4">
        &copy; 2024 University Club Management System. All rights reserved By IH Safy.
    </p>
</footer>

<script>
    lucide.createIcons();
    
    function toggleTeam() {
        const modal = document.getElementById('teamModal');
        // Check computed style to see if it's currently hidden
        const isHidden = window.getComputedStyle(modal).display === 'none';
        
        if (isHidden) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Disable scroll
        } else {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Enable scroll
        }
    }

    // Close modal when clicking outside the content area
    document.getElementById('teamModal').addEventListener('click', function(e) {
        if (e.target === this) {
            toggleTeam();
        }
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>

</body>
</html>