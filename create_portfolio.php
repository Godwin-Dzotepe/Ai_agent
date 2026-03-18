<?php
/**
 * Create Portfolio - 5 Step AI Generation
 */
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Creative Professional';

// Fetch all templates for Step 4
$stmt = $pdo->query("SELECT * FROM templates ORDER BY name");
$templates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Your Portfolio - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #050505; color: #fff; overflow-x: hidden; }
        .glass { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .step-container { display: none; }
        .step-container.active { display: block; animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .template-card.selected { border-color: #6366f1; background: rgba(99, 102, 241, 0.1); }
        .progress-bar { height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px; position: relative; }
        .progress-fill { position: absolute; left: 0; top: 0; height: 100%; background: #6366f1; border-radius: 2px; transition: width 0.4s ease; }
        
        @media (max-width: 640px) {
            .step-container h1 { font-size: 2rem; }
            .grid { grid-template-columns: 1fr !important; }
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.02); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-6">

    <div class="max-w-4xl w-full">
        <!-- Progress -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-4">
                <span class="text-xs font-bold uppercase tracking-widest text-slate-500" id="step-label">Step 1 of 5</span>
                <span class="text-xs font-bold text-indigo-400" id="step-percent">20% Complete</span>
            </div>
            <div class="progress-bar">
                <div id="progress-fill" class="progress-fill" style="width: 20%;"></div>
            </div>
        </div>

        <form id="portfolio-form" onsubmit="handleOnboarding(event)" enctype="multipart/form-data">
            <input type="hidden" name="template_name" id="selected-template" value="minimalist">

            <!-- Step 1: Initial Info -->
            <div id="step-1" class="step-container active">
                <div class="mb-8">
                    <h1 class="text-4xl font-extrabold mb-3">Tell us about <span class="text-indigo-500">yourself.</span></h1>
                    <p class="text-slate-400">Provide your basic info to get started.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Portfolio Website Name</label>
                            <input type="text" name="portfolio_name" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:outline-none focus:border-indigo-500 transition-all" placeholder="e.g. My Creative Space" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Bio / Introduction</label>
                            <textarea name="bio" rows="5" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:outline-none focus:border-indigo-500 transition-all resize-none" placeholder="I am a passionate developer with..."></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">GitHub Profile</label>
                            <div class="relative">
                                <i data-lucide="github" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500"></i>
                                <input type="url" name="github" class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-12 pr-4 text-sm focus:outline-none focus:border-indigo-500 transition-all" placeholder="https://github.com/username">
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">LinkedIn Profile</label>
                            <div class="relative">
                                <i data-lucide="linkedin" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500"></i>
                                <input type="url" name="linkedin" class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-12 pr-4 text-sm focus:outline-none focus:border-indigo-500 transition-all" placeholder="https://linkedin.com/in/username">
                            </div>
                        </div>
                        <div class="glass rounded-3xl p-6 border-dashed border-2 border-white/10 flex flex-col items-center justify-center text-center group hover:border-indigo-500/50 transition-all cursor-pointer" onclick="document.getElementById('cv-upload').click()">
                            <input type="file" id="cv-upload" name="document" class="hidden" accept=".pdf,.docx,.txt">
                            <div class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                <i data-lucide="file-up" class="w-6 h-6 text-slate-400"></i>
                            </div>
                            <h3 class="font-bold text-white text-sm mb-1">Upload CV / Resume</h3>
                            <p class="text-[10px] text-slate-500 px-2">Drag and drop your PDF or DOCX here.</p>
                            <div id="file-name" class="mt-2 text-indigo-400 text-[10px] font-bold"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex justify-end">
                    <button type="button" onclick="nextStep(2)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-4 rounded-2xl font-bold transition-all transform hover:scale-105 flex items-center gap-2">
                        <span>Continue</span>
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Services, Email, Location, Skills -->
            <div id="step-2" class="step-container">
                <div class="mb-8">
                    <h1 class="text-4xl font-extrabold mb-3">Your <span class="text-indigo-500">Expertise.</span></h1>
                    <p class="text-slate-400">Tell us about what you do and where you are.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Services Offered</label>
                            <textarea name="services" rows="3" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:outline-none focus:border-indigo-500 transition-all resize-none" placeholder="e.g. Web Development, UI/UX Design"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Skills</label>
                            <textarea name="skills" rows="3" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:outline-none focus:border-indigo-500 transition-all resize-none" placeholder="e.g. React, Node.js, Tailwind CSS"></textarea>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Email Address</label>
                            <input type="email" name="email" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:outline-none focus:border-indigo-500 transition-all" placeholder="hello@example.com" value="<?php echo $_SESSION['user_email'] ?? ''; ?>">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Location</label>
                            <div class="relative">
                                <i data-lucide="map-pin" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500"></i>
                                <input type="text" name="location" class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-12 pr-4 text-sm focus:outline-none focus:border-indigo-500 transition-all" placeholder="City, Country">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex justify-between">
                    <button type="button" onclick="prevStep(1)" class="text-slate-400 hover:text-white font-bold flex items-center gap-2">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                        <span>Back</span>
                    </button>
                    <button type="button" onclick="nextStep(3)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-4 rounded-2xl font-bold transition-all transform hover:scale-105 flex items-center gap-2">
                        <span>Continue</span>
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: WhatsApp, Call, Logo -->
            <div id="step-3" class="step-container">
                <div class="mb-8">
                    <h1 class="text-4xl font-extrabold mb-3">Contact & <span class="text-indigo-500">Branding.</span></h1>
                    <p class="text-slate-400">How can people reach you and what's your brand?</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">WhatsApp Number</label>
                            <div class="relative">
                                <i data-lucide="message-square" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500"></i>
                                <input type="tel" name="whatsapp" class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-12 pr-4 text-sm focus:outline-none focus:border-indigo-500 transition-all" placeholder="+1 234 567 890">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Call Number</label>
                            <div class="relative">
                                <i data-lucide="phone" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500"></i>
                                <input type="tel" name="phone_call" class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-12 pr-4 text-sm focus:outline-none focus:border-indigo-500 transition-all" placeholder="+1 234 567 890">
                            </div>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="glass rounded-3xl p-6 border-dashed border-2 border-white/10 flex flex-col items-center justify-center text-center group hover:border-indigo-500/50 transition-all cursor-pointer h-full" onclick="document.getElementById('logo-upload').click()">
                            <input type="file" id="logo-upload" name="logo" class="hidden" accept="image/*">
                            <div id="logo-preview-container" class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform overflow-hidden">
                                <i data-lucide="image" class="w-8 h-8 text-slate-400" id="logo-icon"></i>
                                <img id="logo-preview" class="hidden w-full h-full object-cover">
                            </div>
                            <h3 class="font-bold text-white text-sm mb-1">User Logo</h3>
                            <p class="text-[10px] text-slate-500 px-2">Upload your personal logo or headshot.</p>
                            <div id="logo-name" class="mt-2 text-indigo-400 text-[10px] font-bold"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex justify-between">
                    <button type="button" onclick="prevStep(2)" class="text-slate-400 hover:text-white font-bold flex items-center gap-2">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                        <span>Back</span>
                    </button>
                    <button type="button" onclick="nextStep(4)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-4 rounded-2xl font-bold transition-all transform hover:scale-105 flex items-center gap-2">
                        <span>Continue</span>
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Step 4: Template Selection -->
            <div id="step-4" class="step-container">
                <div class="mb-8">
                    <h1 class="text-4xl font-extrabold mb-3">Select your <span class="text-indigo-500">Design.</span></h1>
                    <p class="text-slate-400">Choose a layout that matches your professional personality.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                    <?php foreach($templates as $tmpl): ?>
                    <div class="template-card glass rounded-3xl overflow-hidden border border-white/5 cursor-pointer transition-all hover:translate-y-[-4px]" onclick="selectTemplate('<?php echo strtolower($tmpl['name']); ?>', this)">
                        <img src="<?php echo $tmpl['preview_class']; ?>" class="w-full aspect-video object-cover" alt="">
                        <div class="p-4 flex justify-between items-center">
                            <span class="font-bold text-sm"><?php echo htmlspecialchars($tmpl['name']); ?></span>
                            <i data-lucide="check-circle" class="w-4 h-4 text-indigo-500 opacity-0 transition-opacity check-icon"></i>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-12 flex justify-between">
                    <button type="button" onclick="prevStep(3)" class="text-slate-400 hover:text-white font-bold flex items-center gap-2">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                        <span>Back</span>
                    </button>
                    <button type="button" onclick="nextStep(5)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-4 rounded-2xl font-bold transition-all transform hover:scale-105 flex items-center gap-2">
                        <span>Final Step</span>
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Step 5: Final Review -->
            <div id="step-5" class="step-container">
                <div class="mb-8 text-center">
                    <h1 class="text-4xl font-extrabold mb-3">Ready to <span class="text-indigo-500">Launch?</span></h1>
                    <p class="text-slate-400">Any last-minute details before we generate your portfolio?</p>
                </div>

                <div class="max-w-2xl mx-auto space-y-6">
                    <div class="glass rounded-3xl p-8 border border-white/5">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Additional Information (Optional)</label>
                        <textarea name="extra_info" rows="6" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:outline-none focus:border-indigo-500 transition-all resize-none" placeholder="e.g. Highlight my recent work with AI..."></textarea>
                    </div>
                    
                    <div class="bg-indigo-500/5 rounded-3xl p-6 border border-indigo-500/10 flex items-start gap-4">
                        <i data-lucide="sparkles" class="w-6 h-6 text-indigo-400 shrink-0 mt-1"></i>
                        <p class="text-sm text-slate-400 leading-relaxed">Our AI will analyze all your data, extract your professional strengths, and generate a marketing-focused portfolio in a modern, confident tone.</p>
                    </div>
                </div>

                <div class="mt-12 flex justify-between items-center">
                    <button type="button" onclick="prevStep(4)" class="text-slate-400 hover:text-white font-bold flex items-center gap-2">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                        <span>Back</span>
                    </button>
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-12 py-5 rounded-2xl font-black transition-all transform hover:scale-105 active:scale-95 shadow-xl shadow-indigo-500/20 flex items-center gap-3">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                        <span>Generate Portfolio</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Generating Overlay -->
    <div id="loading-overlay" class="fixed inset-0 bg-black z-[100] hidden items-center justify-center flex-col text-center">
        <div class="w-24 h-24 mb-8 relative">
            <div class="absolute inset-0 border-4 border-indigo-500/20 rounded-full"></div>
            <div class="absolute inset-0 border-4 border-indigo-500 rounded-full border-t-transparent animate-spin"></div>
            <i data-lucide="sparkles" class="absolute inset-0 m-auto w-8 h-8 text-indigo-500"></i>
        </div>
        <h2 class="text-3xl font-bold mb-3 tracking-tight">AI is crafting your <span class="text-indigo-500">story...</span></h2>
        <p id="loading-status" class="text-slate-500 font-medium max-w-xs px-4">Analyzing your bio and data to generate a pixel-perfect portfolio.</p>
    </div>

    <script>
        lucide.createIcons();

        document.getElementById('cv-upload').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                document.getElementById('file-name').textContent = 'Selected: ' + this.files[0].name;
            }
        });

        document.getElementById('logo-upload').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                document.getElementById('logo-name').textContent = 'Selected: ' + this.files[0].name;
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('logo-preview').src = event.target.result;
                    document.getElementById('logo-preview').classList.remove('hidden');
                    document.getElementById('logo-icon').classList.add('hidden');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        function nextStep(step) {
            document.querySelectorAll('.step-container').forEach(el => el.classList.remove('active'));
            document.getElementById('step-' + step).classList.add('active');
            
            const percent = (step / 5) * 100;
            document.getElementById('progress-fill').style.width = percent + '%';
            document.getElementById('step-label').innerText = 'Step ' + step + ' of 5';
            document.getElementById('step-percent').innerText = Math.round(percent) + '% Complete';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function prevStep(step) {
            nextStep(step);
        }

        function selectTemplate(name, el) {
            document.querySelectorAll('.template-card').forEach(c => {
                c.classList.remove('selected');
                c.querySelector('.check-icon').classList.add('opacity-0');
            });
            el.classList.add('selected');
            el.querySelector('.check-icon').classList.remove('opacity-0');
            document.getElementById('selected-template').value = name;
        }

        async function handleOnboarding(e) {
            e.preventDefault();
            
            const overlay = document.getElementById('loading-overlay');
            const status = document.getElementById('loading-status');
            overlay.style.display = 'flex';
            
            const formData = new FormData(e.target);
            
            try {
                status.textContent = 'Uploading documents and analyzing profile...';
                
                const response = await fetch('api/generate_portfolio.php', {
                    method: 'POST',
                    body: formData
                });
                
                const responseText = await response.text();
                let result;
                
                try {
                    result = JSON.parse(responseText);
                } catch (e) {
                    console.error('Invalid JSON response:', responseText);
                    throw new Error('The server returned an invalid response.');
                }
                
                if (result.success) {
                    status.textContent = 'Almost there! Finalizing your portfolio...';
                    window.location.href = result.redirect;
                } else {
                    alert('Generation failed: ' + result.error);
                    overlay.style.display = 'none';
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred during generation: ' + err.message);
                overlay.style.display = 'none';
            }
        }
    </script>
</body>
</html>
