<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antony-Token - The Energetic Ant Cryptocurrency!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .ant-bounce {
            animation: antBounce 2s ease-in-out infinite;
        }
        
        @keyframes antBounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .coin-spin {
            animation: coinSpin 4s linear infinite;
        }
        
        @keyframes coinSpin {
            0% {
                transform: rotateY(0deg);
            }
            100% {
                transform: rotateY(360deg);
            }
        }
        
        .pulse-glow {
            animation: pulseGlow 2s ease-in-out infinite alternate;
        }
        
        @keyframes pulseGlow {
            from {
                box-shadow: 0 0 20px rgba(255, 193, 7, 0.5);
            }
            to {
                box-shadow: 0 0 40px rgba(255, 193, 7, 0.8);
            }
        }
        
        .slide-in-left {
            animation: slideInLeft 1s ease-out;
        }
        
        @keyframes slideInLeft {
            from {
                transform: translateX(-100px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .slide-in-right {
            animation: slideInRight 1s ease-out;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-yellow-400 via-orange-400 to-red-500 min-h-screen">
    <!-- Header -->
    <header class="container mx-auto px-6 py-4 relative z-50">
        <nav class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="text-4xl ant-bounce">🐜</div>
                <h1 class="text-2xl font-bold text-white">Antony-Token</h1>
            </div>
            <div class="hidden md:flex space-x-6">
                <a href="#about" class="text-white hover:text-yellow-200 transition-colors font-medium">About</a>
                <a href="#features" class="text-white hover:text-yellow-200 transition-colors font-medium">Features</a>
                <a href="#tokenomics" class="text-white hover:text-yellow-200 transition-colors font-medium">Tokenomics</a>
                <a href="#roadmap" class="text-white hover:text-yellow-200 transition-colors font-medium">Roadmap</a>
                <a href="#community" class="text-white hover:text-yellow-200 transition-colors font-medium">Community</a>
            </div>
            <button class="md:hidden text-white text-2xl">☰</button>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="container mx-auto px-6 py-20 text-center relative overflow-hidden">
        <div class="max-w-5xl mx-auto relative z-10">
            <div class="text-8xl mb-8 ant-bounce">🐜</div>
            <h1 class="text-5xl md:text-8xl font-bold text-white mb-6 leading-tight">
                ANTONY-TOKEN
            </h1>
            <p class="text-xl md:text-3xl text-white mb-8 opacity-90 max-w-4xl mx-auto">
                Small but MIGHTY! 💪<br>
                Join the most energetic ant colony in the crypto world!
            </p>
            <div class="flex flex-col md:flex-row gap-6 justify-center items-center mb-16">
                <button class="bg-white text-orange-600 px-10 py-5 rounded-full font-bold text-xl hover:bg-yellow-100 transform hover:scale-105 transition-all shadow-2xl pulse-glow">
                    🚀 Buy Antony Now!
                </button>
                <button class="border-3 border-white text-white px-10 py-5 rounded-full font-bold text-xl hover:bg-white hover:text-orange-600 transition-all shadow-xl">
                    📊 View Chart
                </button>
                <button class="border-3 border-white text-white px-10 py-5 rounded-full font-bold text-xl hover:bg-white hover:text-orange-600 transition-all shadow-xl">
                    📖 Whitepaper
                </button>
            </div>
            
            <!-- Animated Elements -->
            <div class="flex justify-center space-x-8 mb-12">
                <div class="coin-spin text-6xl">🪙</div>
                <div class="float-animation text-6xl" style="animation-delay: 1s">💎</div>
                <div class="coin-spin text-6xl" style="animation-delay: 2s">🚀</div>
            </div>
            
            <!-- Live Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-white">$0.0001</div>
                    <div class="text-sm text-white opacity-80">Price</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-300">+24.5%</div>
                    <div class="text-sm text-white opacity-80">24h Change</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-white">$2.5M</div>
                    <div class="text-sm text-white opacity-80">Market Cap</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-white">15K+</div>
                    <div class="text-sm text-white opacity-80">Holders</div>
                </div>
            </div>
        </div>
        
        <!-- Background Decorations -->
        <div class="absolute top-20 left-10 text-4xl opacity-30 float-animation">🐜</div>
        <div class="absolute top-40 right-20 text-3xl opacity-20 ant-bounce" style="animation-delay: 1s">🐜</div>
        <div class="absolute bottom-20 left-20 text-5xl opacity-25 float-animation" style="animation-delay: 2s">🐜</div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-white py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-bold text-gray-800 mb-6">Why Antony-Token? 🤔</h2>
                <p class="text-2xl text-gray-600 max-w-3xl mx-auto">Like hardworking ants, we're building the future of crypto with determination and unity!</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                <div class="text-center p-10 rounded-2xl bg-gradient-to-br from-yellow-100 to-orange-100 hover:shadow-2xl transition-all transform hover:scale-105 slide-in-left">
                    <div class="text-6xl mb-6 float-animation">💪</div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-4">Strong & Resilient</h3>
                    <p class="text-gray-600 text-lg">Like ants that can lift 50x their body weight, Antony-Token is built for durability and stability in any market condition!</p>
                </div>
                
                <div class="text-center p-10 rounded-2xl bg-gradient-to-br from-green-100 to-blue-100 hover:shadow-2xl transition-all transform hover:scale-105">
                    <div class="text-6xl mb-6 float-animation" style="animation-delay: 0.5s">🤝</div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-4">Solid Community</h3>
                    <p class="text-gray-600 text-lg">The strongest ant colony! Together we build an extraordinary ecosystem where every member thrives and succeeds.</p>
                </div>
                
                <div class="text-center p-10 rounded-2xl bg-gradient-to-br from-purple-100 to-pink-100 hover:shadow-2xl transition-all transform hover:scale-105 slide-in-right">
                    <div class="text-6xl mb-6 float-animation" style="animation-delay: 1s">🚀</div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-4">Continuous Innovation</h3>
                    <p class="text-gray-600 text-lg">Always moving forward! Cutting-edge technology and constant development for a bright and prosperous future.</p>
                </div>
            </div>
            
            <!-- Mission Statement -->
            <div class="mt-20 text-center bg-gradient-to-r from-orange-500 to-red-600 rounded-3xl p-12 text-white">
                <h3 class="text-4xl font-bold mb-6">Our Mission 🎯</h3>
                <p class="text-xl max-w-4xl mx-auto leading-relaxed">
                    To create a decentralized ecosystem where small investors can achieve big dreams. Just like ants work together to build mighty colonies, 
                    Antony-Token brings people together to build wealth and financial freedom for everyone.
                </p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="gradient-bg py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-bold text-white mb-6">Revolutionary Features 🌟</h2>
                <p class="text-2xl text-white opacity-90">Ant-powered technology that changes everything!</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105">
                    <div class="text-5xl mb-6">⚡</div>
                    <h3 class="text-2xl font-bold text-white mb-4">Lightning Fast</h3>
                    <p class="text-white opacity-80 text-lg">Transactions as quick as ants running! Sub-second confirmations for instant trading.</p>
                </div>
                
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105">
                    <div class="text-5xl mb-6">🔒</div>
                    <h3 class="text-2xl font-bold text-white mb-4">Ultra Secure</h3>
                    <p class="text-white opacity-80 text-lg">Colony-level security! Advanced encryption and multi-layer protection protocols.</p>
                </div>
                
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105">
                    <div class="text-5xl mb-6">💰</div>
                    <h3 class="text-2xl font-bold text-white mb-4">Low Fees</h3>
                    <p class="text-white opacity-80 text-lg">Economical like ants storing food! Minimal transaction costs for maximum profits.</p>
                </div>
                
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105">
                    <div class="text-5xl mb-6">🌍</div>
                    <h3 class="text-2xl font-bold text-white mb-4">Eco-Friendly</h3>
                    <p class="text-white opacity-80 text-lg">Green as nature! Carbon-neutral blockchain technology for sustainable future.</p>
                </div>
            </div>
            
            <!-- Additional Features -->
            <div class="mt-16 grid md:grid-cols-2 gap-12">
                <div class="bg-white bg-opacity-15 backdrop-blur-lg rounded-3xl p-10">
                    <h3 class="text-3xl font-bold text-white mb-6">🎮 Play-to-Earn Games</h3>
                    <p class="text-white opacity-90 text-lg mb-6">
                        Engage in exciting ant-themed games and earn real Antony-Tokens! Build your colony, compete with others, and get rewarded for your strategic skills.
                    </p>
                    <button class="bg-yellow-400 text-gray-800 px-6 py-3 rounded-full font-bold hover:bg-yellow-300 transition-colors">
                        Start Playing 🎯
                    </button>
                </div>
                
                <div class="bg-white bg-opacity-15 backdrop-blur-lg rounded-3xl p-10">
                    <h3 class="text-3xl font-bold text-white mb-6">🏆 Staking Rewards</h3>
                    <p class="text-white opacity-90 text-lg mb-6">
                        Stake your Antony-Tokens and earn passive income! Up to 25% APY for long-term holders who believe in our colony's future.
                    </p>
                    <button class="bg-green-400 text-gray-800 px-6 py-3 rounded-full font-bold hover:bg-green-300 transition-colors">
                        Start Staking 💎
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Tokenomics Section -->
    <section id="tokenomics" class="bg-gray-900 py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-bold text-white mb-6">Tokenomics 📊</h2>
                <p class="text-2xl text-gray-300">Fair distribution for a thriving ant colony!</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="space-y-8">
                        <div class="flex items-center justify-between bg-gray-800 rounded-xl p-6">
                            <div>
                                <h3 class="text-xl font-bold text-white">Total Supply</h3>
                                <p class="text-gray-400">Fixed supply, no inflation</p>
                            </div>
                            <div class="text-2xl font-bold text-yellow-400">1,000,000,000</div>
                        </div>
                        
                        <div class="flex items-center justify-between bg-gray-800 rounded-xl p-6">
                            <div>
                                <h3 class="text-xl font-bold text-white">Liquidity Pool</h3>
                                <p class="text-gray-400">Locked for 2 years</p>
                            </div>
                            <div class="text-2xl font-bold text-blue-400">40%</div>
                        </div>
                        
                        <div class="flex items-center justify-between bg-gray-800 rounded-xl p-6">
                            <div>
                                <h3 class="text-xl font-bold text-white">Community Rewards</h3>
                                <p class="text-gray-400">Staking & gaming rewards</p>
                            </div>
                            <div class="text-2xl font-bold text-green-400">30%</div>
                        </div>
                        
                        <div class="flex items-center justify-between bg-gray-800 rounded-xl p-6">
                            <div>
                                <h3 class="text-xl font-bold text-white">Development</h3>
                                <p class="text-gray-400">Vested over 3 years</p>
                            </div>
                            <div class="text-2xl font-bold text-purple-400">20%</div>
                        </div>
                        
                        <div class="flex items-center justify-between bg-gray-800 rounded-xl p-6">
                            <div>
                                <h3 class="text-xl font-bold text-white">Marketing</h3>
                                <p class="text-gray-400">Growth & partnerships</p>
                            </div>
                            <div class="text-2xl font-bold text-red-400">10%</div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="relative inline-block">
                        <div class="w-80 h-80 rounded-full bg-gradient-to-r from-yellow-400 via-orange-500 to-red-600 flex items-center justify-center text-8xl ant-bounce">
                            🐜
                        </div>
                        <div class="absolute -top-4 -right-4 bg-yellow-400 text-gray-800 px-4 py-2 rounded-full font-bold">
                            Fair Launch! 🚀
                        </div>
                    </div>
                    <h3 class="text-3xl font-bold text-white mt-8 mb-4">No Presale, No Team Tokens!</h3>
                    <p class="text-gray-300 text-lg">100% fair launch with community-first approach</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Roadmap Section -->
    <section id="roadmap" class="bg-white py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-bold text-gray-800 mb-6">Roadmap 🗺️</h2>
                <p class="text-2xl text-gray-600">Our journey to crypto dominance!</p>
            </div>
            
            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-1/2 transform -translate-x-1/2 w-1 h-full bg-gradient-to-b from-yellow-400 to-red-600 rounded-full"></div>
                
                <div class="space-y-16">
                    <!-- Q1 2024 -->
                    <div class="flex items-center">
                        <div class="w-1/2 pr-8 text-right">
                            <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl p-8 shadow-xl">
                                <h3 class="text-2xl font-bold text-white mb-4">Q1 2024 - Launch Phase 🚀</h3>
                                <ul class="text-white space-y-2">
                                    <li>✅ Token Launch & DEX Listing</li>
                                    <li>✅ Community Building</li>
                                    <li>✅ Website & Social Media</li>
                                    <li>✅ Initial Marketing Campaign</li>
                                </ul>
                            </div>
                        </div>
                        <div class="w-8 h-8 bg-yellow-400 rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-1/2 pl-8"></div>
                    </div>
                    
                    <!-- Q2 2024 -->
                    <div class="flex items-center">
                        <div class="w-1/2 pr-8"></div>
                        <div class="w-8 h-8 bg-orange-500 rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-1/2 pl-8">
                            <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl p-8 shadow-xl">
                                <h3 class="text-2xl font-bold text-white mb-4">Q2 2024 - Growth Phase 📈</h3>
                                <ul class="text-white space-y-2">
                                    <li>🔄 CEX Listings (Major Exchanges)</li>
                                    <li>🔄 Staking Platform Launch</li>
                                    <li>🔄 Partnership Announcements</li>
                                    <li>🔄 Mobile App Development</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q3 2024 -->
                    <div class="flex items-center">
                        <div class="w-1/2 pr-8 text-right">
                            <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-8 shadow-xl">
                                <h3 class="text-2xl font-bold text-white mb-4">Q3 2024 - Innovation Phase 🎮</h3>
                                <ul class="text-white space-y-2">
                                    <li>⏳ Play-to-Earn Game Launch</li>
                                    <li>⏳ NFT Marketplace</li>
                                    <li>⏳ Cross-chain Integration</li>
                                    <li>⏳ DAO Governance Launch</li>
                                </ul>
                            </div>
                        </div>
                        <div class="w-8 h-8 bg-purple-500 rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-1/2 pl-8"></div>
                    </div>
                    
                    <!-- Q4 2024 -->
                    <div class="flex items-center">
                        <div class="w-1/2 pr-8"></div>
                        <div class="w-8 h-8 bg-green-500 rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-1/2 pl-8">
                            <div class="bg-gradient-to-r from-green-500 to-blue-500 rounded-2xl p-8 shadow-xl">
                                <h3 class="text-2xl font-bold text-white mb-4">Q4 2024 - Expansion Phase 🌍</h3>
                                <ul class="text-white space-y-2">
                                    <li>⏳ Global Marketing Campaign</li>
                                    <li>⏳ Enterprise Partnerships</li>
                                    <li>⏳ Advanced DeFi Features</li>
                                    <li>⏳ Metaverse Integration</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Section -->
    <section id="community" class="gradient-bg py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-bold text-white mb-6">Join Our Colony! 🐜</h2>
                <p class="text-2xl text-white opacity-90">Connect with thousands of ant enthusiasts worldwide!</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                <a href="#" class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105 group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">💬</div>
                    <h3 class="text-2xl font-bold text-white mb-2">Telegram</h3>
                    <p class="text-white opacity-80">25,000+ Members</p>
                </a>
                
                <a href="#" class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105 group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">🐦</div>
                    <h3 class="text-2xl font-bold text-white mb-2">Twitter</h3>
                    <p class="text-white opacity-80">50,000+ Followers</p>
                </a>
                
                <a href="#" class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105 group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">💬</div>
                    <h3 class="text-2xl font-bold text-white mb-2">Discord</h3>
                    <p class="text-white opacity-80">15,000+ Members</p>
                </a>
                
                <a href="#" class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8 text-center hover:bg-opacity-30 transition-all transform hover:scale-105 group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">📺</div>
                    <h3 class="text-2xl font-bold text-white mb-2">YouTube</h3>
                    <p class="text-white opacity-80">10,000+ Subscribers</p>
                </a>
            </div>
            
            <!-- Newsletter Signup -->
            <div class="bg-white bg-opacity-15 backdrop-blur-lg rounded-3xl p-12 text-center">
                <h3 class="text-4xl font-bold text-white mb-6">Stay Updated! 📧</h3>
                <p class="text-xl text-white opacity-90 mb-8">Get the latest news, updates, and exclusive offers directly to your inbox!</p>
                <div class="flex flex-col md:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" placeholder="Enter your email..." class="flex-1 px-6 py-4 rounded-full text-gray-800 font-medium focus:outline-none focus:ring-4 focus:ring-yellow-400">
                    <button class="bg-yellow-400 text-gray-800 px-8 py-4 rounded-full font-bold hover:bg-yellow-300 transition-colors">
                        Subscribe 🚀
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-gray-900 py-20">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-700 transition-colors">
                    <div class="text-5xl font-bold text-yellow-400 mb-4">15K+</div>
                    <p class="text-white text-xl">Active Holders</p>
                    <p class="text-gray-400">Growing daily! 🐜</p>
                </div>
                <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-700 transition-colors">
                    <div class="text-5xl font-bold text-green-400 mb-4">$2.5M</div>
                    <p class="text-white text-xl">Market Cap</p>
                    <p class="text-gray-400">Still early! 💎</p>
                </div>
                <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-700 transition-colors">
                    <div class="text-5xl font-bold text-blue-400 mb-4">24/7</div>
                    <p class="text-white text-xl">Active Trading</p>
                    <p class="text-gray-400">Never sleeps! ⚡</p>
                </div>
                <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-700 transition-colors">
                    <div class="text-5xl font-bold text-purple-400 mb-4">100%</div>
                    <p class="text-white text-xl">Ant Spirit!</p>
                    <p class="text-gray-400">Pure energy! 🔥</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-gradient-to-r from-orange-500 to-red-600 py-24">
        <div class="container mx-auto px-6 text-center">
            <div class="text-8xl mb-8 ant-bounce">🐜</div>
            <h2 class="text-5xl md:text-6xl font-bold text-white mb-8">Ready to Join the Colony?</h2>
            <p class="text-2xl text-white mb-12 opacity-90 max-w-4xl mx-auto">
                Don't miss out! Join thousands of other ants and achieve success together! 
                The future is bright when we work as one colony! 🌟
            </p>
            <div class="flex flex-col md:flex-row gap-6 justify-center mb-12">
                <button class="bg-white text-orange-600 px-12 py-6 rounded-full font-bold text-2xl hover:bg-yellow-100 transform hover:scale-105 transition-all shadow-2xl pulse-glow">
                    🎯 Buy Antony Now!
                </button>
                <button class="border-3 border-white text-white px-12 py-6 rounded-full font-bold text-2xl hover:bg-white hover:text-orange-600 transition-all shadow-xl">
                    💬 Join Telegram
                </button>
                <button class="border-3 border-white text-white px-12 py-6 rounded-full font-bold text-2xl hover:bg-white hover:text-orange-600 transition-all shadow-xl">
                    📊 View Chart
                </button>
            </div>
            
            <!-- Trust Indicators -->
            <div class="flex flex-wrap justify-center gap-8 text-white opacity-80">
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">🔒</span>
                    <span class="font-medium">Liquidity Locked</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">✅</span>
                    <span class="font-medium">Contract Verified</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">🛡️</span>
                    <span class="font-medium">Audit Passed</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">🤝</span>
                    <span class="font-medium">Community Owned</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 py-16">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="text-4xl">🐜</div>
                        <span class="text-white font-bold text-2xl">Antony-Token</span>
                    </div>
                    <p class="text-gray-400 mb-6">The most energetic cryptocurrency in the world! Join our ant colony and build wealth together.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white hover:text-yellow-400 transition-colors text-2xl">📱</a>
                        <a href="#" class="text-white hover:text-yellow-400 transition-colors text-2xl">🐦</a>
                        <a href="#" class="text-white hover:text-yellow-400 transition-colors text-2xl">💬</a>
                        <a href="#" class="text-white hover:text-yellow-400 transition-colors text-2xl">📧</a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-bold text-lg mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#about" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors">Features</a></li>
                        <li><a href="#tokenomics" class="text-gray-400 hover:text-white transition-colors">Tokenomics</a></li>
                        <li><a href="#roadmap" class="text-gray-400 hover:text-white transition-colors">Roadmap</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-bold text-lg mb-4">Resources</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Whitepaper</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Audit Report</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Brand Kit</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Help Center</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-bold text-lg mb-4">Contract Info</h4>
                    <div class="bg-gray-800 rounded-lg p-4">
                        <p class="text-gray-400 text-sm mb-2">Contract Address:</p>
                        <p class="text-white font-mono text-xs break-all">0x1234...5678</p>
                        <button class="bg-yellow-400 text-gray-800 px-4 py-2 rounded-lg font-bold text-sm mt-3 hover:bg-yellow-300 transition-colors">
                            Copy Address
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-8 text-center">
                <p class="text-gray-400 mb-4">© 2024 Antony-Token. All rights reserved. Built with ❤️ by the best ant colony!</p>
                <p class="text-gray-500 text-sm">
                    Disclaimer: Cryptocurrency investments carry risk. Please do your own research before investing.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add click effects to buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
                
                // Add some fun feedback
                if (this.textContent.includes('Buy') || this.textContent.includes('Subscribe')) {
                    // Create a temporary success message
                    const message = document.createElement('div');
                    message.textContent = '🎉 Action completed!';
                    message.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg font-bold z-50 animate-bounce';
                    document.body.appendChild(message);
                    
                    setTimeout(() => {
                        message.remove();
                    }, 2000);
                }
            });
        });

        // Copy contract address functionality
        document.addEventListener('DOMContentLoaded', function() {
            const copyButton = document.querySelector('button:contains("Copy Address")');
            if (copyButton) {
                copyButton.addEventListener('click', function() {
                    navigator.clipboard.writeText('0x1234567890abcdef1234567890abcdef12345678');
                    this.textContent = 'Copied! ✅';
                    setTimeout(() => {
                        this.textContent = 'Copy Address';
                    }, 2000);
                });
            }
        });

        // Add scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for scroll animations
        document.querySelectorAll('section > div').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'977d8032425afce8',t:'MTc1NjY1MzUwOS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
