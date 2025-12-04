@extends('layouts.app')

@section('title', $settings['site_name'] ?? 'Portfolio')

@section('content')

<!-- Hero Section -->
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
    <!-- Animated Background -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-20 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float"></div>
        <div class="absolute top-40 right-10 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-float" style="animation-delay: 4s;"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="animate-on-scroll">
                <div class="inline-block mb-4 px-4 py-2 bg-gradient-cool rounded-full text-white text-sm font-semibold">
                    {{ $settings['hero_title'] ?? 'Welcome' }}
                </div>
                
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-display font-bold mb-6 leading-tight">
                    <span class="bg-gradient-rainbow bg-clip-text text-transparent">
                        {{ $profile->full_name ?? 'Your Name' }}
                    </span>
                </h1>
                
                <h2 class="text-2xl md:text-3xl text-gray-700 font-semibold mb-6">
                    {{ $profile->headline ?? '' }}
                </h2>
                
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    {{ $profile->bio ?? '' }}
                </p>
                
                <div class="flex flex-wrap gap-4">
                    <a href="#projects" class="px-8 py-4 bg-gradient-cool text-white rounded-full font-semibold hover:shadow-glow transition-all duration-300 inline-flex items-center gap-2">
                        View Projects
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#contact" class="px-8 py-4 backdrop-blur-md bg-white/70 border-2 border-gray-200 rounded-full font-semibold hover:shadow-glass-lg transition-all duration-300">
                        Contact Me
                    </a>
                </div>

                <!-- Social Links -->
                <div class="flex gap-4 mt-8">
                    @if(!empty($settings['social_linkedin']))
                    <a href="{{ $settings['social_linkedin'] }}" target="_blank" class="p-3 rounded-full backdrop-blur-md bg-white/70 shadow-glass hover:shadow-glass-lg hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    @endif
                    @if(!empty($settings['social_github']))
                    <a href="{{ $settings['social_github'] }}" target="_blank" class="p-3 rounded-full backdrop-blur-md bg-white/70 shadow-glass hover:shadow-glass-lg hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-5 h-5 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    @endif
                    @if(!empty($settings['social_instagram']))
                    <a href="{{ $settings['social_instagram'] }}" target="_blank" class="p-3 rounded-full backdrop-blur-md bg-white/70 shadow-glass hover:shadow-glass-lg hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    @endif
                    @if(!empty($settings['social_behance']))
                    <a href="{{ $settings['social_behance'] }}" target="_blank" class="p-3 rounded-full backdrop-blur-md bg-white/70 shadow-glass hover:shadow-glass-lg hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M22 7h-7v-2h7v2zm1.726 10c-.442 1.297-2.029 3-5.101 3-3.074 0-5.564-1.729-5.564-5.675 0-3.91 2.325-5.92 5.466-5.92 3.082 0 4.964 1.782 5.375 4.426.078.506.109 1.188.095 2.14h-8.027c.13 3.211 3.483 3.312 4.588 2.029h3.168zm-7.686-4h4.965c-.105-1.547-1.136-2.219-2.477-2.219-1.466 0-2.277.768-2.488 2.219zm-9.574 6.988h-6.466v-14.967h6.953c5.476.081 5.58 5.444 2.72 6.906 3.461 1.26 3.577 8.061-3.207 8.061zm-3.466-8.988h3.584c2.508 0 2.906-3-.312-3h-3.272v3zm3.391 3h-3.391v3.016h3.341c3.055 0 2.868-3.016.05-3.016z"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Right Content - Profile Image -->
            <div class="animate-on-scroll lg:justify-self-end">
                <div class="relative">
                    <!-- Glass Card -->
                    <div class="backdrop-blur-lg bg-white/40 rounded-3xl shadow-glass-lg p-8 border border-white/50">
                        @if($profile && $profile->photo)
                        <img src="{{ asset('storage/' . $profile->photo) }}" 
                             alt="{{ $profile->full_name }}" 
                             class="w-full h-auto rounded-2xl shadow-2xl">
                        @else
                        <div class="w-full aspect-square bg-gradient-rainbow rounded-2xl flex items-center justify-center">
                            <span class="text-8xl text-white font-bold">{{ substr($profile->full_name ?? 'U', 0, 1) }}</span>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Floating Elements -->
                    <div class="absolute -top-6 -right-6 backdrop-blur-md bg-white/70 rounded-2xl shadow-glass p-4 animate-float">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-cool rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold">Available for</p>
                                <p class="text-xs text-gray-600">Freelance Work</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                About <span class="bg-gradient-rainbow bg-clip-text text-transparent">Me</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Learn more about my journey and what drives my passion
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Info Card 1 -->
            <div class="backdrop-blur-md bg-white/70 rounded-2xl shadow-glass p-8 hover:shadow-glass-lg transition-all duration-300 animate-on-scroll">
                <div class="w-16 h-16 bg-gradient-cool rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ $profile->job_title ?? 'Professional' }}</h3>
                <p class="text-gray-600">Passionate about creating meaningful digital experiences through design and data</p>
            </div>

            <!-- Info Card 2 -->
            <div class="backdrop-blur-md bg-white/70 rounded-2xl shadow-glass p-8 hover:shadow-glass-lg transition-all duration-300 animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="w-16 h-16 bg-gradient-warm rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ $profile->location ?? 'Location' }}</h3>
                <p class="text-gray-600">Based in Indonesia, available for remote collaborations worldwide</p>
            </div>

            <!-- Info Card 3 -->
            <div class="backdrop-blur-md bg-white/70 rounded-2xl shadow-glass p-8 hover:shadow-glass-lg transition-all duration-300 animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="w-16 h-16 bg-gradient-sunset rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">Contact</h3>
                <p class="text-gray-600">{{ $profile->email ?? 'email@example.com' }}</p>
                @if($profile && $profile->phone)
                <p class="text-gray-600 mt-2">{{ $profile->phone }}</p>
                @endif
            </div>
        </div>
    </div>
</section>


<!-- Projects Section -->
<section id="projects" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                Featured <span class="bg-gradient-rainbow bg-clip-text text-transparent">Projects</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Showcase of my recent work and achievements
            </p>
        </div>

        @foreach($projects as $category => $categoryProjects)
            @if($categoryProjects->count() > 0)
            <div class="mb-16">
                <!-- Category Header -->
                <div class="flex items-center gap-4 mb-8 animate-on-scroll">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $category }}</h3>
                    <div class="flex-1 h-1 bg-gradient-cool rounded-full"></div>
                </div>

                <!-- Projects Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($categoryProjects as $project)
                    <div class="group backdrop-blur-md bg-white/70 rounded-2xl shadow-glass hover:shadow-glass-lg transition-all duration-300 overflow-hidden animate-on-scroll">
                        <!-- Project Thumbnail -->
                        <div class="relative h-48 overflow-hidden bg-gradient-rainbow">
                            @if($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" 
                                 alt="{{ $project->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-4xl text-white font-bold">{{ substr($project->title, 0, 1) }}</span>
                            </div>
                            @endif
                            
                            <!-- Category Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-sm rounded-full text-xs font-semibold text-gray-800">
                                    {{ $project->category }}
                                </span>
                            </div>
                        </div>

                        <!-- Project Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-transparent group-hover:bg-gradient-cool group-hover:bg-clip-text transition-all duration-300">
                                {{ $project->title }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                {{ $project->short_desc }}
                            </p>

                            <!-- Tech Stack -->
                            @if($project->tech_stack)
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach(explode(',', $project->tech_stack) as $tech)
                                <span class="px-2 py-1 bg-gray-100 rounded-lg text-xs text-gray-700">
                                    {{ trim($tech) }}
                                </span>
                                @endforeach
                            </div>
                            @endif

                            <!-- Links - PERBAIKAN DI SINI -->
                            <div class="flex gap-3">
                                @if($project->link_demo)
                                <a href="{{ $project->link_demo }}" 
                                   target="_blank" 
                                   class="flex-1 px-4 py-2 bg-gradient-cool text-white rounded-lg text-center text-sm font-semibold hover:shadow-glow-sm transition-all duration-300 inline-flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    View Demo
                                </a>
                                @endif
                                
                                @if($project->link_github)
                                <a href="{{ $project->link_github }}" 
                                   target="_blank" 
                                   class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-semibold hover:bg-gray-200 transition-colors flex items-center justify-center"
                                   title="View on GitHub">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                    </svg>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>
</section>

<!-- Skills Section - UPDATED -->
<section id="skills" class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                Skills & <span class="bg-gradient-rainbow bg-clip-text text-transparent">Expertise</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Technologies and tools I work with
            </p>
        </div>

        <div class="space-y-12">
            @foreach($skills as $category => $categorySkills)
                @if($categorySkills->count() > 0)
                <div class="animate-on-scroll">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <span class="w-2 h-8 bg-gradient-cool rounded-full"></span>
                        {{ $category }}
                    </h3>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($categorySkills as $skill)
                        <div class="backdrop-blur-md bg-white/70 rounded-xl shadow-glass p-6 hover:shadow-glass-lg transition-all duration-300">
                            <div class="flex justify-between items-center mb-3">
                                <span class="font-semibold text-gray-800">{{ $skill->name }}</span>
                                <span class="text-sm font-bold text-gray-600">{{ $skill->level }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                               <div class="bg-gradient-cool h-full rounded-full transition-all duration-1000" 
                                      @style(['width' => $skill->level . '%'])></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- Experience Section - UPDATED dengan Group by Year -->
<section id="experience" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                Work <span class="bg-gradient-rainbow bg-clip-text text-transparent">Experience</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                My professional journey and accomplishments
            </p>
        </div>

        <div class="max-w-4xl mx-auto">
            @foreach($experiences as $year => $yearExperiences)
            <div class="mb-12">
                <!-- Year Header -->
                <div class="flex items-center gap-4 mb-8 animate-on-scroll">
                    <div class="px-6 py-2 bg-gradient-cool text-white rounded-full font-bold text-lg">
                        {{ $year }}
                    </div>
                    <div class="flex-1 h-0.5 bg-gray-300"></div>
                </div>

                <!-- Timeline -->
                <div class="relative">
                    <!-- Timeline Line -->
                    <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gradient-cool"></div>

                    @foreach($yearExperiences as $experience)
                    <div class="relative pl-20 pb-12 animate-on-scroll">
                        <!-- Timeline Dot -->
                        <div class="absolute left-5 top-2 w-6 h-6 bg-gradient-cool rounded-full border-4 border-white shadow-lg"></div>

                        <!-- Content Card -->
                        <div class="backdrop-blur-md bg-white/70 rounded-2xl shadow-glass p-6 hover:shadow-glass-lg transition-all duration-300">
                            <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">{{ $experience->role }}</h3>
                                    <p class="text-lg text-gray-700 font-semibold">{{ $experience->company }}</p>
                                </div>
                                <span class="px-4 py-2 bg-gradient-cool text-white rounded-full text-sm font-semibold whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($experience->start_date)->format('M Y') }} - 
                                    {{ $experience->end_date ? \Carbon\Carbon::parse($experience->end_date)->format('M Y') : 'Present' }}
                                </span>
                            </div>
                            @if($experience->description)
                            <p class="text-gray-600 leading-relaxed">{{ $experience->description }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Certificates Section - PERBAIKAN LINK -->
<section id="certificates" class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                Certificates & <span class="bg-gradient-rainbow bg-clip-text text-transparent">Achievements</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Professional certifications and accomplishments
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            @foreach($certificates as $certificate)
            <div class="backdrop-blur-md bg-white/70 rounded-2xl shadow-glass p-6 hover:shadow-glass-lg transition-all duration-300 animate-on-scroll">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 bg-gradient-sunset rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $certificate->title }}</h3>
                        <p class="text-gray-600 font-semibold mb-2">{{ $certificate->issuer }}</p>
                        <p class="text-sm text-gray-500">
                            Issued: {{ \Carbon\Carbon::parse($certificate->issue_date)->format('F Y') }}
                        </p>
                        @if($certificate->credential_url || $certificate->file)
                        <a href="{{ $certificate->credential_url ?? asset('storage/' . $certificate->file) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-2 mt-3 text-sm font-semibold text-blue-600 hover:text-blue-700">
                            View Certificate
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                Get In <span class="bg-gradient-rainbow bg-clip-text text-transparent">Touch</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Have a project in mind? Let's work together!
            </p>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="backdrop-blur-lg bg-white/70 rounded-3xl shadow-glass-lg p-8 md:p-12 animate-on-scroll">
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Your Name</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   required
                                   class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 transition-all duration-300 backdrop-blur-sm bg-white/50"
                                   placeholder="John Doe">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Your Email</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   required
                                   class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 transition-all duration-300 backdrop-blur-sm bg-white/50"
                                   placeholder="john@example.com">
                        </div>
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Your Message</label>
                        <textarea id="message" 
                                  name="message" 
                                  rows="6" 
                                  required
                                  class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 transition-all duration-300 backdrop-blur-sm bg-white/50 resize-none"
                                  placeholder="Tell me about your project..."></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="px-10 py-4 bg-gradient-cool text-white rounded-full font-bold text-lg hover:shadow-glow transition-all duration-300 inline-flex items-center gap-3">
                            Send Message
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Contact Info -->
                <div class="mt-12 pt-12 border-t border-gray-200">
                    <div class="grid md:grid-cols-3 gap-6 text-center">
                        <div>
                            <div class="w-12 h-12 bg-gradient-cool rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">Email</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $profile->email ?? '' }}</p>
                        </div>

                        <div>
                            <div class="w-12 h-12 bg-gradient-warm rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">Phone</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $profile->phone ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <div class="w-12 h-12 bg-gradient-sunset rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">Location</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $profile->location ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Smooth scroll with offset for fixed navbar
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offset = 100;
                const targetPosition = target.offsetTop - offset;
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Animate skill bars on scroll
    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBar = entry.target.querySelector('.bg-gradient-cool');
                if (progressBar) {
                    progressBar.style.width = progressBar.getAttribute('style').match(/width:\s*(\d+)%/)[1] + '%';
                }
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('#skills .backdrop-blur-md').forEach(el => {
        skillObserver.observe(el);
    });
</script>
@endpush