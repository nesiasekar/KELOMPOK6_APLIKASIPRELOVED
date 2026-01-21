<x-app-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        .modal-pencarian { z-index: 99999 !important; }
        
        .hero-swiper { width: 100%; height: 100%; border-radius: inherit; }
        .hero-swiper img { width: 100%; height: 100%; object-fit: cover; }

        .fixed.inset-0 { z-index: 9999 !important; }

       .blue-nav a.active-donasi { 
            color: #ffffff; 
            text-decoration: underline;
            font-weight: 800;
            border-radius: 12px;
        }

        .product-list-card {
            display: flex; background: white; border-radius: 25px;
            padding: 15px; border: 1px solid #f0f0f0; transition: all 0.3s ease;
            cursor: pointer; align-items: center;
        }
        .product-list-card:hover {
            transform: translateX(8px); border-color: #7392FF;
            box-shadow: 0 10px 25px rgba(115, 146, 255, 0.1);
        }

        .product-img-wrapper {
            width: 120px; height: 120px; flex-shrink: 0; 
            border-radius: 20px; overflow: hidden;
        }
        .product-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }

        /* --- EXISTING AESTHETIC SECTION CSS --- */
        .aesthetic-section {
            max-width: 1200px; margin: 40px auto; position: relative; padding: 20px;
        }
        .collage-container {
            background: linear-gradient(135deg, #FFF0F5 0%, #F0F4FF 100%);
            border-radius: 40px; padding: 50px; position: relative; overflow: hidden;
            border: 3px dashed #FFB6C1; display: flex; align-items: center;
            justify-content: space-between; box-shadow: 0 15px 35px rgba(115, 146, 255, 0.1);
        }
        .paper-tape {
            position: absolute; top: -15px; left: 50%; transform: translateX(-50%) rotate(-2deg);
            width: 180px; height: 40px; background: rgba(255,255,255,0.7);
            backdrop-filter: blur(4px); box-shadow: 0 4px 10px rgba(0,0,0,0.05); z-index: 2;
        }
        .collage-text h2 {
            font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 36px;
            color: #2D3748; line-height: 1.2; margin-bottom: 10px; position: relative; z-index: 2;
        }
        .highlight-word {
            background: #7392FF; color: white; padding: 0 10px; transform: rotate(-2deg);
            display: inline-block; border-radius: 5px;
        }
        .handwritten-note {
            font-family: 'Permanent Marker', cursive; color: #FF85B3; font-size: 24px;
            transform: rotate(-5deg); position: absolute; top: -20px; right: -20px;
        }
        .sticker {
            position: absolute; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1)); transition: transform 0.3s ease;
        }
        .sticker:hover { transform: scale(1.1) rotate(5deg); }
        .sticker-1 { bottom: 20px; right: 80px; font-size: 60px; color: #FF85B3; transform: rotate(15deg); }
        .sticker-2 { top: 30px; left: 20px; font-size: 40px; color: #7392FF; transform: rotate(-10deg); opacity: 0.2; }
        .sticker-3 { top: 50%; right: 20px; font-size: 30px; color: #FFD700; transform: rotate(25deg); }

        .polaroid-frame {
            background: white; padding: 15px 15px 40px 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transform: rotate(3deg); width: 200px; position: relative; z-index: 1;
        }
        .polaroid-img { width: 100%; height: 180px; background: #eee; object-fit: cover; }
        .polaroid-tape {
            position: absolute; top: -10px; left: 50%; transform: translateX(-50%);
            width: 80px; height: 25px; background: rgba(255,220,220,0.8);
        }

        /* --- NEW ADDITION: SPLIT COLLAGE GRID --- */
        .split-collage-wrapper {
            max-width: 1200px; margin: 30px auto; padding: 0 20px;
        }
        .split-grid {
            display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 25px;
        }
        
        /* Box 1: Notebook Style */
        .ornament-box-1 {
            background-color: #fff;
            background-image: linear-gradient(#e1e8f0 1px, transparent 1px);
            background-size: 100% 25px; 
            border-radius: 30px; padding: 40px; position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 2px solid #edf2f7;
            overflow: hidden; display: flex; flex-direction: column; justify-content: center;
        }
        
        /* Box 2: Polaroid Style */
        .ornament-box-2 {
            background: linear-gradient(135deg, #FFF5F7 0%, #ffe3ec 100%);
            border-radius: 30px; padding: 30px; position: relative;
            border: 2px dashed #FFB6C1; box-shadow: 0 10px 30px rgba(255, 182, 193, 0.2);
            overflow: hidden; display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: transform 0.3s;
        }
        .ornament-box-2:hover { transform: translateY(-5px); }

        .washi-tape-new {
            position: absolute; height: 35px; width: 120px;
            background: rgba(255,255,255,0.6); backdrop-filter: blur(4px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); z-index: 10;
        }
        .tape-pos-1 { top: -15px; left: 50%; transform: translateX(-50%) rotate(2deg); }
        .tape-pos-2 { top: 15px; right: -30px; transform: rotate(45deg); width: 100px; background: #FF85B3; opacity: 0.5; }

        .stack-photo {
            position: relative; width: 140px; height: 160px;
        }
        .photo-item {
            background: white; padding: 8px 8px 25px 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); position: absolute;
            width: 100%; height: 100%; transition: 0.3s;
        }
        .photo-item img { width: 100%; height: 100%; object-fit: cover; background: #eee; }
        .ph-1 { transform: rotate(-8deg); z-index: 1; top: 5px; left: -15px; }
        .ph-2 { transform: rotate(6deg); z-index: 2; top: 0; left: 10px; }
        .ornament-box-2:hover .ph-1 { transform: rotate(-12deg) translateX(-8px); }
        .ornament-box-2:hover .ph-2 { transform: rotate(12deg) translateX(8px); }

        @media (max-width: 768px) {
            .collage-container { flex-direction: column; text-align: center; gap: 30px; }
            .polaroid-frame { transform: rotate(0); width: 100%; max-width: 250px; }
            .split-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="main-wrapper" x-data="{ 
        showPopover: false, 
        showPrelovedModal: false, 
        showDonationModal: false,
        showProfileMenu: false,
        prelovedImages: [],
        donationImages: [],
        showWishlistModal: false, 
        wishlist: [],
        searchQuery: '', 
        showCategoryModal: false,
        selectedCategory: '',
        categoryProducts: [],
        showDetailModal: false,
        selectedProduct: {},
        activeImageIndex: 0,

        async init() {
            try {
                const response = await fetch('/wishlist/ids');
                if (response.ok) {
                    this.wishlist = await response.json();
                }
            } catch (err) {
                console.error('Gagal mengambil data wishlist:', err);
            }
        },

        async toggleWishlist(productId) {
            try {
                const response = await fetch(`/wishlist/toggle/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    if (this.wishlist.includes(productId)) {
                        this.wishlist = this.wishlist.filter(id => id !== productId);
                    } else {
                        this.wishlist.push(productId);
                    }
                }
            } catch (err) {
                console.error('Gagal update wishlist:', err);
            }
        },

        openDetail(p) {
            console.log('Membuka detail:', p.name);
            let productData = JSON.parse(JSON.stringify(p));

            if (typeof productData.images === 'string') {
                try { productData.images = JSON.parse(productData.images); } catch(e) { productData.images = []; }
            }

            this.selectedProduct = productData;
            this.activeImageIndex = 0;
            this.showDetailModal = true;
        },

        handleFileSelect(event, type) {
            const files = Array.from(event.target.files).slice(0, 10);
            const previews = [];
            files.forEach(file => {
                previews.push(URL.createObjectURL(file));
            });
            if(type === 'preloved') this.prelovedImages = previews;
            else this.donationImages = previews;
        },

        performSearch() {
            if (this.searchQuery.length < 2) {
                this.showCategoryModal = false;
                return;
            }
            this.selectedCategory = 'Mencari: ' + this.searchQuery;
            this.showCategoryModal = true; 

            fetch(`/api/search?query=${this.searchQuery}`)
                .then(res => res.json())
                .then(data => {
                    this.categoryProducts = (data.products || []).map(p => {
                        if (typeof p.images === 'string') {
                            try { p.images = JSON.parse(p.images); } catch(e) { p.images = []; }
                        }
                        return p;
                    });
                })
                .catch(err => {
                    console.error('Gagal mengambil data:', err);
                    this.categoryProducts = [];
                });
        }
    }">
        
        <div class="custom-header">
            <div class="logo-text">LooPin</div>
            
            <div class="search-container" style="position: relative;">
                <input type="text" x-model="searchQuery" @input.debounce.500ms="performSearch()" class="search-input" placeholder="Lookin' for something?">
                <i class="fas fa-search" style="position: absolute; right: 20px; top: 12px; color: #cbd5e0;"></i>
            </div>

            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="position: relative;">
                    <button @click="showPopover = !showPopover" style="background: #FF85B3; color: white; border: none; width: 38px; height: 38px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(255, 133, 179, 0.4);">
                        <i class="fas fa-plus" style="font-size: 18px;"></i>
                    </button>

                    <div x-show="showPopover" @click.outside="showPopover = false" x-transition x-cloak
                         style="position: absolute; top: 48px; right: -5px; width: 190px; background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 100; padding: 10px; border: 1px solid #f5f5f5;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <div @click="showPopover = false; showPrelovedModal = true" style="background: #7392FF; color: white; padding: 10px; border-radius: 15px; cursor: pointer; display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 700;">
                                <i class="fas fa-tag"></i> Barang Preloved
                            </div>
                            <div @click="showPopover = false; showDonationModal = true" style="background: #FF85B3; color: white; padding: 10px; border-radius: 15px; cursor: pointer; display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 700;">
                                <i class="fas fa-heart"></i> Barang Donasi
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: center; position: relative; cursor: pointer; height: 38px;" @click="showWishlistModal = true">
                    <i class="fa-heart text-xl transition-all" 
                    :class="wishlist.length > 0 ? 'fas text-red-400' : 'far text-gray-400'"></i>
                    <template x-if="wishlist.length > 0">
                        <span x-text="wishlist.length" 
                            style="position: absolute; top: -5px; right: -12px; background: #FF85B3; color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; font-weight: 800; border: 2px solid white; line-height: 1;">
                        </span>
                    </template>
                </div>
                
                <div x-data="{ unreadCount: {{ \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() }} }"
                    style="display: flex; align-items: center; justify-content: center; position: relative; cursor: pointer; height: 38px;" 
                    onclick="window.location.href='{{ route('chat.home') }}'">
                    <i class="far fa-comment-dots text-gray-400 hover:text-[#5066B3] text-xl transition-all"></i>
                    <template x-if="unreadCount > 0">
                        <span x-text="unreadCount" 
                            style="position: absolute; top: -5px; right: -12px; background: #5066B3; color: white; font-size: 10px; padding: 2px 6px; border-radius: 50%; font-weight: 800; border: 2px solid white; line-height: 1;">
                        </span>
                    </template>
                </div>
                
                <div style="position: relative; display: flex; align-items: center; gap: 10px; border-left: 1px solid #eee; padding-left: 15px; cursor: pointer;" 
                     @click="showProfileMenu = !showProfileMenu">
                    <span style="font-size: 13px; font-weight: 600; color: #4A5568;">{{ Auth::user()->name }}</span>
                    <div style="width: 35px; height: 35px; border-radius: 50%; background: #CBD5E0; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user text-white text-xs"></i>
                    </div>

                    <div x-show="showProfileMenu" @click.outside="showProfileMenu = false" x-transition x-cloak
                         style="position: absolute; top: 45px; right: 0; width: 150px; background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 110; padding: 8px; border: 1px solid #f0f0f0;">
                        <div style="display: flex; flex-direction: column; gap: 5px;">
                            <a href="{{ route('profile.dashboard') }}" style="text-decoration: none; color: #4A5568; padding: 10px; border-radius: 10px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-user-circle" style="color: #7392FF;"></i> Profile
                            </a>
                            <hr style="border: 0; border-top: 1px solid #eee; margin: 5px 0;">
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" style="width: 100%; text-align: left; background: none; border: none; color: #FF85B3; padding: 10px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px;">
                                    <i class="fas fa-sign-out-alt"></i> Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div> 
        </div> 

        <nav class="blue-nav">
            <a href="{{ route('dashboard') }}" class="active-donasi" >Beranda</a>
            <a href="{{ route('kategori') }}">Kategori</a>
            <a href="{{ route('donasi.index') }}">Barang Donasi</a>
        </nav>

        <div class="hero-section" style="overflow: hidden; position: relative;">
            <div class="swiper hero-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide"><img src="{{ asset('img/modal1.png') }}" class="hero-image"></div>
                    <div class="swiper-slide"><img src="{{ asset('img/modal2.png') }}" class="hero-image"></div>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next" style="color: #fff; transform: scale(0.6);"></div>
                <div class="swiper-button-prev" style="color: #fff; transform: scale(0.6);"></div>
            </div>
        </div>

        <div class="split-collage-wrapper">
            <div class="split-grid">
                
                <div class="ornament-box-1">
                    <div class="washi-tape-new tape-pos-1"></div>
                    <i class="fas fa-paperclip" style="position: absolute; top: -5px; right: 20px; font-size: 35px; color: #CBD5E0; z-index: 2;"></i>
                    
                    <h3 style="font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 800; color: #2D3748; line-height: 1.3;">
                        Give Items,<br> <span style="color: #7392FF; background: #e6fffa; padding: 0 5px; border-radius: 5px;">Spread Smiles!</span>
                    </h3>
                    <p style="color: #718096; margin-top: 10px; font-size: 13px;">
                        Punya barang tak terpakai? Jangan dibuang! Donasikan di sini.
                    </p>

                    <div style="margin-top: 20px;">
                        <button @click="showDonationModal = true" style="background: #2D3748; color: white; padding: 10px 20px; border-radius: 12px; font-weight: 600; cursor: pointer; border: none; display: flex; align-items: center; gap: 8px; font-size: 12px;">
                            <i class="fas fa-box-open"></i> Mulai Donasi
                        </button>
                    </div>
                </div>

                <div class="ornament-box-2" @click="window.location.href='{{ route('kategori') }}'">
                    <div class="washi-tape-new tape-pos-2"></div>
                    
                    <div class="stack-photo">
                        <div class="photo-item ph-1">
                            <img src="{{ asset('img/icon.png') }}" onerror="this.src='https://placehold.co/200x200?text=Preloved'">
                        </div>
                        <div class="photo-item ph-2">
                            <img src="{{ asset('img/modal1.png') }}" onerror="this.src='https://placehold.co/200x200?text=Thrift'">
                            <div style="text-align: center; margin-top: 5px; font-size: 10px; font-weight: 700; color: #555;">Thrift Finds</div>
                        </div>
                    </div>

                    <span style="font-family: 'Permanent Marker', cursive; position: absolute; bottom: 15px; left: 20px; color: #FF85B3; transform: rotate(5deg); font-size: 18px; z-index: 10;">Shop Now!</span>
                </div>

            </div>
        </div>
        <div class="aesthetic-section">
            <div class="collage-container">
                <div class="paper-tape"></div>
                
                <div class="collage-text" style="flex: 1; padding-right: 20px;">
                    <div style="position: relative; display: inline-block;">
                        <h2 style="margin: 0;">Be a part of<br><span class="highlight-word">Sustainable</span> Story</h2>
                        <span class="handwritten-note">So Cool!</span>
                    </div>
                    <p style="color: #718096; margin-top: 15px; font-size: 14px; max-width: 400px;">
                        Temukan harta karun unik atau berikan barangmu kehidupan kedua. Bergabunglah dengan lingkaran kebaikan LooPin!
                    </p>
                    <div style="margin-top: 20px; display: flex; gap: 10px;">
                        <div style="width: 40px; height: 40px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 10px rgba(0,0,0,0.05);">
                            <i class="fas fa-recycle" style="color: #48BB78;"></i>
                        </div>
                        <div style="width: 40px; height: 40px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 10px rgba(0,0,0,0.05);">
                            <i class="fas fa-heart" style="color: #FF85B3;"></i>
                        </div>
                        <div style="width: 40px; height: 40px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 10px rgba(0,0,0,0.05);">
                            <i class="fas fa-star" style="color: #F6E05E;"></i>
                        </div>
                    </div>
                </div>

                <div style="position: relative;">
                    <i class="fas fa-certificate sticker sticker-3"></i>
                    
                    <div class="polaroid-frame">
                        <div class="polaroid-tape"></div>
                        <img src="{{ asset('img/icon.png') }}" class="polaroid-img" alt="Aesthetic Pic" onerror="this.src='https://placehold.co/200x200?text=LooPin'">
                        <div style="text-align: center; margin-top: 10px; font-family: 'Permanent Marker', cursive; color: #4A5568; font-size: 14px;">
                            #LooPinVibes
                        </div>
                    </div>

                    <i class="fas fa-heart sticker sticker-1"></i>
                    <i class="fas fa-cloud sticker sticker-2"></i>
                </div>
            </div>
        </div>

        <div style="max-width: 1200px; margin: 50px auto; padding: 0 20px;">
           <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 25px; position: relative;">
            <h2 style="font-size: 24px; font-weight: 800; color: #2D3748;">Barang Preloved</h2>
            
            <a href="{{ route('kategori') }}" style="position: absolute; right: 0; font-size: 13px; font-weight: 700; color: #7392FF; text-decoration: none;">Lihat Semua</a>
        </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px;">
                @forelse($products->where('type', 'preloved')->take(8) as $product)
                <div class="product-card" style="background: white; border-radius: 30px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f0f0f0; transition: transform 0.3s ease;">
                    <div style="position: relative; height: 200px;">
                        <span style="position: absolute; top: 15px; left: 15px; background: rgba(115, 146, 255, 0.9); color: white; padding: 5px 12px; border-radius: 12px; font-size: 9px; font-weight: 800; z-index: 10; text-transform: uppercase;">{{ $product->category }}</span>
                        <img src="{{ asset('storage/' . $product->images[0]) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="padding: 20px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #2D3748; margin-bottom: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $product->name }}</h3>
                        <p style="font-size: 11px; color: #A0AEC0; margin-bottom: 12px;"><i class="fas fa-user-circle" style="margin-right: 5px;"></i> {{ $product->user->name }}</p>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 17px; font-weight: 800; color: #7392FF;">Rp{{ number_format($product->price, 0, ',', '.') }}</span>

                            <div style="display: flex; gap: 6px; align-items: center;"> 
                                <button @click="openDetail(@js($product))" type="button" style="background: #F0F4FF; color: #7392FF; border: none; width: 35px; height: 35px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-shopping-bag"></i>
                                </button>

                                <button @click.stop="toggleWishlist({{ $product->id }})" 
                                        style="border: none; background: #FFF0F3; color: #FF85B3; width: 35px; height: 35px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.3s;">
                                    <i :class="wishlist.includes({{ $product->id }}) ? 'fas fa-heart' : 'far fa-heart'" style="font-size: 14px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <p style="grid-column: 1/-1; text-align: center; color: #CBD5E0; padding: 40px;">Belum ada barang preloved aktif.</p>
                @endforelse
            </div>
        </div>

        <div style="max-width: 1200px; margin: 50px auto 100px; padding: 0 20px;">
            <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 25px; position: relative;">
                
                <h2 style="font-size: 22px; font-weight: 800; color: #2D3748;">Berbagi Kebaikan (Donasi)</h2>
                <a href="{{ route('donasi.index') }}" style="position: absolute; right: 0; font-size: 13px; font-weight: 700; color: #FF85B3; text-decoration: none;">Lihat Semua</a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px;">
                @forelse($products->where('type', 'donation')->take(8) as $product)
                <div class="product-card" style="background: white; border-radius: 30px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f0f0f0;">
                    <div style="position: relative; height: 200px;">
                        <span style="position: absolute; top: 15px; left: 15px; background: rgba(255, 133, 179, 0.9); color: white; padding: 5px 12px; border-radius: 12px; font-size: 9px; font-weight: 800; z-index: 10; text-transform: uppercase;">{{ $product->category }}</span>
                        <img src="{{ asset('storage/' . $product->images[0]) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="padding: 20px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #2D3748; margin-bottom: 5px;">{{ $product->name }}</h3>
                        <p style="font-size: 11px; color: #A0AEC0; margin-bottom: 12px;">Alasan: {{ Str::limit($product->description, 30) }}</p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 14px; font-weight: 800; color: #FF85B3; background: #FFF5F8; padding: 5px 15px; border-radius: 10px;">DONASI</span>
                            <button @click="openDetail(@js($product))" style="background: #FF85B3; color: white; border: none; padding: 8px 15px; border-radius: 12px; cursor: pointer; font-size: 11px; font-weight: 700;">Detail</button>
                        </div>
                    </div>
                </div>
                @empty
                <p style="grid-column: 1/-1; text-align: center; color: #CBD5E0; padding: 40px;">Belum ada donasi aktif.</p>
                @endforelse
            </div>
        </div>

        <div x-show="showPrelovedModal" x-transition x-cloak class="fixed inset-0 flex items-center justify-center p-4" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);">
            <div @click.outside="showPrelovedModal = false" class="bg-white rounded-[30px] w-full max-w-[400px] shadow-2xl overflow-hidden relative" style="max-height: 95vh; overflow-y: auto;">
                <div style="background: linear-gradient(135deg, #7392FF 0%, #8da8ff 100%); padding: 15px; text-align: center; color: white;">
                    <h3 style="font-size: 14px; font-weight: 800; margin: 0; letter-spacing: 1px;">JUAL PRELOVED</h3>
                    <button @click="showPrelovedModal = false" style="position: absolute; top: 12px; right: 15px; background: rgba(255,255,255,0.2); border: none; color: white; width: 22px; height: 22px; border-radius: 50%; cursor: pointer;"><i class="fas fa-times" style="font-size: 10px;"></i></button>
                </div>
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" style="padding: 20px;">
                    @csrf
                    <input type="hidden" name="type" value="preloved">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Nama Barang</label>
                            <input type="text" name="name" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                        </div>
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Kategori</label>
                            <select name="category" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600; color: #4A5568;">
                                <option value="" disabled selected>Pilih Kategori</option>
                                <option value="Fashion">Fashion</option>
                                <option value="Electronic">Electronic</option>
                                <option value="Alat Rumah Tangga">Alat Rumah Tangga</option>
                                <option value="Buku">Buku</option>
                                <option value="Mainan">Mainan</option>
                                <option value="Hobi">Hobi & Kpop</option>
                                <option value="Olahraga">Olahraga</option>
                                <option value="Otomotif">Otomotif</option>
                                <option value="Seni">Musik & Seni</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                                <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Harga</label>
                                <input type="number" name="price" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                            </div>
                            <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                                <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Lama Pakai</label>
                                <input type="text" name="usage_duration" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                            </div>
                        </div>
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Foto Produk</label>
                            <input type="file" name="images[]" multiple @change="handleFileSelect($event, 'preloved')" style="font-size: 10px; width: 100%;">
                        </div>
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Deskripsi</label>
                            <textarea name="description" rows="2" style="width: 100%; border: none; background: transparent; outline: none; font-size: 12px; resize: none;"></textarea>
                        </div>
                    </div>
                    <button type="submit" style="width: 100%; margin-top: 15px; padding: 12px; border-radius: 15px; background: #7392FF; color: white; font-weight: 800; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(115, 146, 255, 0.3);">UPLOAD BARANG</button>
                </form>
            </div>
        </div>

        <div x-show="showDonationModal" x-transition x-cloak class="fixed inset-0 flex items-center justify-center p-4" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);">
            <div @click.outside="showDonationModal = false" class="bg-white rounded-[30px] w-full max-w-[400px] shadow-2xl overflow-hidden relative" style="max-height: 95vh; overflow-y: auto;">
                <div style="background: linear-gradient(135deg, #FF85B3 0%, #ffabbd 100%); padding: 15px; text-align: center; color: white;">
                    <h3 style="font-size: 14px; font-weight: 800; margin: 0; letter-spacing: 1px;">DONASI BARANG</h3>
                    <button @click="showDonationModal = false" style="position: absolute; top: 12px; right: 15px; background: rgba(255,255,255,0.2); border: none; color: white; width: 22px; height: 22px; border-radius: 50%; cursor: pointer;"><i class="fas fa-times" style="font-size: 10px;"></i></button>
                </div>
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" style="padding: 20px;">
                    @csrf
                    <input type="hidden" name="type" value="donation">
                    <input type="hidden" name="price" value="0">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="background: #fffafa; padding: 8px 12px; border-radius: 15px; border: 1px solid #fff0f5;">
                            <label style="font-size: 10px; font-weight: 800; color: #FF85B3; text-transform: uppercase;">Nama Barang</label>
                            <input type="text" name="name" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                        </div>
                        <div style="background: #fffafa; padding: 8px 12px; border-radius: 15px; border: 1px solid #fff0f5;">
                            <label style="font-size: 10px; font-weight: 800; color: #FF85B3; text-transform: uppercase;">Alasan Donasi</label>
                            <textarea name="description" rows="3" required placeholder="Ceritakan kenapa kamu ingin mendonasikan ini..." style="width: 100%; border: none; background: transparent; outline: none; font-size: 12px; resize: none;"></textarea>
                        </div>
                        <div style="background: #fffafa; padding: 8px 12px; border-radius: 15px; border: 1px solid #fff0f5;">
                            <label style="font-size: 10px; font-weight: 800; color: #FF85B3; text-transform: uppercase;">Foto Barang</label>
                            <input type="file" name="images[]" multiple @change="handleFileSelect($event, 'donation')" style="font-size: 10px; width: 100%;">
                        </div>
                    </div>
                    <button type="submit" style="width: 100%; margin-top: 15px; padding: 12px; border-radius: 15px; background: #FF85B3; color: white; font-weight: 800; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(255, 133, 179, 0.3);">KIRIM DONASI</button>
                </form>
            </div>
        </div>

        <div x-show="showCategoryModal" x-transition x-cloak 
             class="fixed inset-0 flex items-center justify-center p-4 modal-pencarian"
             style="background: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
            <div @click.outside="showCategoryModal = false" 
                 class="bg-white rounded-[30px] w-full max-w-4xl shadow-2xl overflow-hidden" 
                 style="max-height: 85vh; display: flex; flex-direction: column;">
                <div style="padding: 20px 30px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; background: #f8faff;">
                    <h2 style="font-size: 18px; font-weight: 800; color: #2D3748;" x-text="selectedCategory"></h2>
                    <button @click="showCategoryModal = false" style="background: none; border: none; font-size: 24px; color: #A0AEC0; cursor: pointer;">&times;</button>
                </div>
                
                <div style="padding: 25px; overflow-y: auto; background: #FBFCFF; flex-grow: 1;">
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <template x-for="product in categoryProducts" :key="product.id">
                            <div class="product-list-card"> 
                                <div class="product-img-wrapper">
                                    <img :src="product.images && product.images.length > 0 ? '/storage/' + product.images[0] : 'https://placehold.co/400x400?text=No+Image'">
                                </div>
                                
                                <div style="padding: 0 20px; flex-grow: 1;">
                                    <h4 x-text="product.name" style="font-size: 18px; font-weight: 800; color: #2D3748; margin: 0;"></h4>
                                    <div style="font-size: 20px; font-weight: 900; color: #7392FF;">
                                        <span x-text="product.price > 0 ? 'Rp' + Number(product.price).toLocaleString('id-ID') : 'GRATIS'"></span>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 10px; align-items: center; padding-right: 10px;">
                                    <button @click.stop="openDetail(product)" 
                                            type="button" 
                                            class="action-btn-blue"
                                            style="background: #F0F4FF; color: #7392FF; border: none; width: 42px; height: 42px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-shopping-bag"></i>
                                    </button>

                                    <button @click.stop="toggleWishlist(product.id)" 
                                            type="button"
                                            class="action-btn-wishlist"
                                            style="border: none; width: 42px; height: 42px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                                            :style="wishlist.includes(product.id) ? 'background: #FFF0F3; color: #FF85B3;' : 'background: #f1f5f9; color: #cbd5e0;'">
                                            <i :class="wishlist.includes(product.id) ? 'fas fa-heart' : 'far fa-heart'"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                        
                        <div x-show="categoryProducts.length === 0" style="text-align: center; padding: 50px 0;">
                            <p style="color: #A0AEC0; font-weight: 600;">Opps! Barang tidak ditemukan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showWishlistModal" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-cloak 
            class="fixed inset-0 flex items-center justify-center p-4" 
            style="background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); z-index: 999999;">
            
            <div @click.outside="showWishlistModal = false" 
                class="bg-white rounded-[40px] w-full max-w-md shadow-2xl overflow-hidden" 
                style="max-height: 80vh; display: flex; flex-direction: column; border: 1px solid #eee;">
                
                <div style="padding: 25px 30px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; background: #FFF5F8;">
                    <div>
                        <h2 style="font-size: 18px; font-weight: 800; color: #FF85B3; margin: 0;">Barang Impian</h2>
                        <p style="font-size: 11px; color: #FFB3CE; margin: 0; font-weight: 600;">DISIMPAN DI WISHLIST</p>
                    </div>
                    <button @click="showWishlistModal = false" style="background: #fff; border: none; width: 35px; height: 35px; border-radius: 50%; font-size: 18px; color: #FF85B3; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(255,133,179,0.2);">&times;</button>
                </div>

                <div style="padding: 20px; overflow-y: auto; flex: 1; background: #fafbff;">
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        @foreach($products as $product)
                        <template x-if="wishlist.includes({{ $product->id }})">
                            <div style="display: flex; gap: 15px; background: white; padding: 12px; border-radius: 25px; align-items: center; border: 1px solid #f0f0f0; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                                <img src="{{ asset('storage/' . $product->images[0]) }}" style="width: 70px; height: 70px; border-radius: 18px; object-fit: cover;">
                                <div style="flex: 1;">
                                    <h4 style="font-size: 14px; font-weight: 700; margin: 0; color: #2D3748;">{{ $product->name }}</h4>
                                    <p style="font-size: 14px; color: #7392FF; font-weight: 800; margin: 3px 0 0 0;">
                                        {{ $product->price > 0 ? 'Rp'.number_format($product->price, 0, ',', '.') : 'Gratis' }}
                                    </p>
                                </div>
                                <div style="display: flex; gap: 8px;">
                                    <button @click="showWishlistModal = false; openDetail(@js($product))" 
                                            style="border: none; background: #F0F4FF; color: #7392FF; width: 35px; height: 35px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.3s;">
                                        <i class="fas fa-shopping-bag" style="font-size: 12px;"></i>
                                    </button>
                                    <button @click="toggleWishlist({{ $product->id }})" 
                                            style="border: none; background: #FFF0F3; color: #FF85B3; width: 35px; height: 35px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.3s;">
                                        <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                        @endforeach
                    </div>
                    <div x-show="wishlist.length === 0" style="text-align: center; padding: 50px 20px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #A0AEC0;">Wishlist masih kosong</h3>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showDetailModal" 
            x-cloak 
            class="fixed inset-0 flex items-center justify-center" 
            style="background: rgba(0,0,0,0.8); backdrop-filter: blur(8px); z-index: 999999; padding: 20px;">
            
        <div @click.outside="showDetailModal = false" 
                style="background: white; width: 100%; max-width: 900px; border-radius: 30px; overflow: hidden; display: flex; flex-direction: row; align-items: stretch; min-height: 500px; max-height: 90vh; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                
            <div style="width: 45%; background: #F3F4F6; padding: 25px; display: flex; flex-direction: column; gap: 15px; border-right: 1px solid #eee;">
        
                <div style="width: 100%; aspect-ratio: 1/1; background: white; border-radius: 20px; overflow: hidden; border: 1px solid #ddd; position: relative;">
                    
                    <template x-if="selectedProduct.images && selectedProduct.images.length > 0">
                        <img :src="'/storage/' + selectedProduct.images[activeImageIndex]" 
                            class="transition-opacity duration-300 ease-in-out"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </template>
                    
                    <template x-if="!selectedProduct.images || selectedProduct.images.length === 0">
                        <img src="https://placehold.co/400x400?text=No+Image" style="width: 100%; height: 100%; object-fit: cover;">
                    </template>

                    <template x-if="selectedProduct.images && selectedProduct.images.length > 1">
                        <div>
                            <button @click="activeImageIndex = activeImageIndex === 0 ? selectedProduct.images.length - 1 : activeImageIndex - 1"
                                    style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); hover:bg-white;">
                                <i class="fas fa-chevron-left" style="color: #333;"></i>
                            </button>

                            <button @click="activeImageIndex = activeImageIndex === selectedProduct.images.length - 1 ? 0 : activeImageIndex + 1"
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); hover:bg-white;">
                                <i class="fas fa-chevron-right" style="color: #333;"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <div style="display: flex; gap: 10px; overflow-x: auto; padding-top: 15px; padding-bottom: 5px;">
                    <template x-if="selectedProduct.images && selectedProduct.images.length > 1">
                        <div style="display: flex; gap: 10px; overflow-x: auto; padding-top: 15px; padding-bottom: 5px;">
                            <template x-for="(img, index) in selectedProduct.images" :key="index">
                                <div @click="activeImageIndex = index"
                                    style="width: 60px; height: 60px; flex-shrink: 0; border-radius: 12px; overflow: hidden; cursor: pointer; transition: all 0.2s;"
                                    :style="activeImageIndex === index ? 'border: 2px solid #5066B3; opacity: 1; transform: scale(0.95);' : 'border: 1px solid #eee; opacity: 0.6;'">
                                    
                                    <img :src="'/storage/' + img" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <div style="width: 55%; padding: 40px; background: white; position: relative; display: flex; flex-direction: column; overflow-y: auto;">
                <button @click="showDetailModal = false" style="position: absolute; top: 20px; right: 20px; background: #eee; border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer;">✕</button>

                <h2 x-text="selectedProduct.name" style="font-size: 24px; font-weight: 800; color: #111; margin: 0 0 5px 0;"></h2>
                <p x-text="selectedProduct.price > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(selectedProduct.price) : 'Gratis'" 
                   style="font-size: 30px; font-weight: 900; color: #5066B3; margin: 0 0 20px 0;"></p>

                <div style="display: flex; gap: 12px; margin-bottom: 25px;">
                    <template x-if="selectedProduct.price > 0">
                        <div style="display: flex; gap: 12px; width: 100%;">
                            <button @click="window.location.href='/chat/' + selectedProduct.user_id + '?product_id=' + selectedProduct.id" 
                                    style="flex: 1; background: #5066B3; color: white; border: none; padding: 16px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.3s; font-size: 15px;">
                                Chat Penjual
                            </button>

                            <button @click="toggleWishlist(selectedProduct.id)" 
                                    type="button"
                                    style="width: 55px; border: 1px solid #eee; background: white; border-radius: 14px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center;"
                                    :style="wishlist.includes(selectedProduct.id) ? 'color: #FF69B4; border-color: #FFB6C1; background: #FFF0F5;' : 'color: #ccc; border-color: #eee;'">
                                <i :class="wishlist.includes(selectedProduct.id) ? 'fas fa-heart' : 'far fa-heart'" style="font-size: 20px;"></i>
                            </button>
                        </div>
                    </template>

                    <template x-if="selectedProduct.price == 0">
                        <div style="width: 100%;">
                            <div style="background: #F0F4FF; color: #7392FF; padding: 15px; border-radius: 15px; text-align: center; font-size: 12px; font-weight: 800; border: 1px dashed #7392FF;">
                                <i class="fas fa-info-circle mr-2"></i> BARANG INI TERSEDIA UNTUK DONASI
                            </div>
                        </div>
                    </template>

                </div>

                    <div style="border-top: 1px solid #eee; padding-top: 20px;">
                        <h4 style="color: #5066B3; margin-bottom: 10px;">Detail Produk</h4>
                        <p x-text="selectedProduct.description" style="font-size: 14px; color: #555; line-height: 1.6;"></p>
                        
                        <div style="margin-top: 20px; background: #f9f9f9; padding: 15px; border-radius: 15px; font-size: 13px;">
                            <div style="display: flex; margin-bottom: 5px;">
                                <span style="width: 100px; color: #888;">Lama Pakai:</span>
                                <b x-text="selectedProduct.usage_duration || '-'"></b>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: auto; padding-top: 20px; display: flex; align-items: center; gap: 10px;">
                        <div style="width: 35px; height: 35px; background: #CBD5E0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user text-white text-xs"></i>
                        </div>
                        <span x-text="selectedProduct.user ? selectedProduct.user.name : 'Penjual'" style="font-weight: bold; font-size: 14px;"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const swiper = new Swiper('.hero-swiper', {
                loop: true,
                autoplay: { delay: 3000 },
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            });
        });
    </script>
</x-app-layout>