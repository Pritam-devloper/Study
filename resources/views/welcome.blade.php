<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Study Buddy - Learn Smarter, Not Harder</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="antialiased bg-gray-50">
    
    <!-- Floating Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass-effect shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="text-4xl transition-transform group-hover:scale-110">📚</div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Study Buddy
                    </span>
                </a>
                
                <!-- Auth Links -->
                @if (Route::has('login'))
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" 
                               class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-full hover:shadow-lg hover:scale-105 transition-all duration-200">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" 
                               class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                                Sign in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" 
                                   class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-full hover:shadow-lg hover:scale-105 transition-all duration-200">
                                    Get Started
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float" style="animation-delay: 1s;"></div>
        </div>
        
        <div class="max-w-7xl mx-auto relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-center lg:text-left space-y-8 animate-fade-in-up">
                    <div class="inline-flex items-center px-4 py-2 bg-blue-50 rounded-full">
                        <span class="text-sm font-semibold text-blue-600">✨ Your Learning Journey Starts Here</span>
                    </div>
                    
                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-tight">
                        <span class="block text-gray-900">Learn Smarter,</span>
                        <span class="block bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Not Harder
                        </span>
                    </h1>
                    
                    <p class="text-xl text-gray-600 max-w-2xl">
                        Access study materials, ace quizzes, and connect with fellow learners. Everything you need to excel, all in one beautiful platform.
                    </p>
                    
                    <!-- CTA Buttons -->
                    @guest
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="{{ route('register') }}" 
                               class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-full hover:shadow-2xl hover:scale-105 transition-all duration-200">
                                Start Learning Free
                                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                            <a href="#features" 
                               class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-gray-700 bg-white rounded-full border-2 border-gray-300 hover:border-blue-600 hover:text-blue-600 transition-all duration-200">
                                Explore Features
                            </a>
                        </div>
                    @else
                        <a href="{{ url('/dashboard') }}" 
                           class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-full hover:shadow-2xl hover:scale-105 transition-all duration-200">
                            Go to Dashboard
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    @endguest
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-8">
                        <div class="text-center lg:text-left">
                            <div class="text-3xl font-bold text-gray-900">500+</div>
                            <div class="text-sm text-gray-600">Study Materials</div>
                        </div>
                        <div class="text-center lg:text-left">
                            <div class="text-3xl font-bold text-gray-900">1000+</div>
                            <div class="text-sm text-gray-600">Students</div>
                        </div>
                        <div class="text-center lg:text-left">
                            <div class="text-3xl font-bold text-gray-900">200+</div>
                            <div class="text-sm text-gray-600">Quizzes</div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Illustration -->
                <div class="relative animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="relative mx-auto w-full max-w-lg">
                        <!-- Main Card -->
                        <div class="relative bg-white rounded-3xl shadow-2xl p-8 transform hover:scale-105 transition-transform duration-300">
                            <div class="text-center space-y-6">
                                <div class="text-8xl animate-float">📚</div>
                                <h3 class="text-2xl font-bold text-gray-900">Start Your Journey</h3>
                                <p class="text-gray-600">Join thousands of students achieving their goals</p>
                                
                                <!-- Feature Pills -->
                                <div class="flex flex-wrap gap-2 justify-center pt-4">
                                    <span class="px-4 py-2 bg-blue-50 text-blue-700 rounded-full text-sm font-medium">📖 Courses</span>
                                    <span class="px-4 py-2 bg-green-50 text-green-700 rounded-full text-sm font-medium">📝 Notes</span>
                                    <span class="px-4 py-2 bg-purple-50 text-purple-700 rounded-full text-sm font-medium">✅ Quizzes</span>
                                    <span class="px-4 py-2 bg-orange-50 text-orange-700 rounded-full text-sm font-medium">💬 Discussions</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Floating Elements -->
                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-r from-blue-400 to-purple-400 rounded-2xl opacity-20 animate-float"></div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-gradient-to-r from-purple-400 to-pink-400 rounded-2xl opacity-20 animate-float" style="animation-delay: 0.5s;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
                    Everything You Need to <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Succeed</span>
                </h2>
                <p class="text-xl text-gray-600">
                    Powerful tools designed to make learning enjoyable and effective
                </p>
            </div>
            
            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="group relative bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">📖</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Rich Courses</h3>
                    <p class="text-gray-600">Explore diverse courses tailored to your learning pace and style</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="group relative bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">📝</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Smart Notes</h3>
                    <p class="text-gray-600">Access comprehensive study notes anytime, anywhere</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="group relative bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">✅</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Interactive Quizzes</h3>
                    <p class="text-gray-600">Test your knowledge with instant feedback and detailed explanations</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="group relative bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">💬</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Active Community</h3>
                    <p class="text-gray-600">Connect and collaborate with peers through discussions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
                    Get Started in <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">3 Simple Steps</span>
                </h2>
                <p class="text-xl text-gray-600">Your learning journey begins today</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="relative text-center">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full text-white text-2xl font-bold shadow-lg">
                        1
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Sign Up Free</h3>
                    <p class="text-gray-600">Create your account in seconds. No credit card required.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="relative text-center">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full text-white text-2xl font-bold shadow-lg">
                        2
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Choose Your Path</h3>
                    <p class="text-gray-600">Browse courses, notes, and quizzes that match your interests.</p>
                </div>
                
                <!-- Step 3 -->
                <div class="relative text-center">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full text-white text-2xl font-bold shadow-lg">
                        3
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Start Learning</h3>
                    <p class="text-gray-600">Dive in and start your journey to success today!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="absolute inset-0 gradient-bg opacity-95"></div>
        
        <div class="relative max-w-4xl mx-auto text-center">
            <h2 class="text-4xl sm:text-5xl font-bold text-white mb-6">
                Ready to Transform Your Learning?
            </h2>
            <p class="text-xl text-blue-100 mb-10">
                Join thousands of students who are already achieving their academic goals
            </p>
            
            @guest
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-purple-600 bg-white rounded-full hover:shadow-2xl hover:scale-105 transition-all duration-200">
                        Get Started Now
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white border-2 border-white rounded-full hover:bg-white hover:text-purple-600 transition-all duration-200">
                        Sign In
                    </a>
                </div>
            @else
                <a href="{{ url('/dashboard') }}" 
                   class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-purple-600 bg-white rounded-full hover:shadow-2xl hover:scale-105 transition-all duration-200">
                    Go to Dashboard
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">📚</div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Study Buddy
                    </span>
                </div>
                
                <!-- Copyright -->
                <p class="text-gray-600">
                    &copy; {{ date('Y') }} Study Buddy. Made with ❤️ for students worldwide.
                </p>
                
                <!-- Social Links (Optional) -->
                <div class="flex items-center space-x-4">
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <span class="sr-only">Twitter</span>
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <span class="sr-only">GitHub</span>
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
