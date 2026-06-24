<x-app-layout>
    
    <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sm:p-8" x-data="{ activeTab: 'info' }">
        <h2 class="text-xl font-bold tracking-tight uppercase border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-6">{{ __('My Account') }}</h2>

        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Side Navigation Tabs -->
            <nav class="flex flex-row lg:flex-col gap-2 w-full lg:w-48 flex-shrink-0 text-xs font-bold uppercase tracking-wider overflow-x-auto pb-4 lg:pb-0 border-b lg:border-b-0 lg:border-r border-[#e5e5e5] dark:border-[#262626]">
                <button @click="activeTab = 'info'" :class="activeTab === 'info' ? 'text-red-500 font-extrabold' : 'text-gray-500'" class="px-3 py-2 text-left hover:text-red-500 focus:outline-none">Profile Info</button>
                <button @click="activeTab = 'orders'" :class="activeTab === 'orders' ? 'text-red-500 font-extrabold' : 'text-gray-500'" class="px-3 py-2 text-left hover:text-red-500 focus:outline-none">Order History</button>
                <button @click="activeTab = 'addresses'" :class="activeTab === 'addresses' ? 'text-red-500 font-extrabold' : 'text-gray-500'" class="px-3 py-2 text-left hover:text-red-500 focus:outline-none">Addresses</button>
                <button @click="activeTab = 'wishlist'" :class="activeTab === 'wishlist' ? 'text-red-500 font-extrabold' : 'text-gray-500'" class="px-3 py-2 text-left hover:text-red-500 focus:outline-none">Wishlist</button>
                <button @click="activeTab = 'reviews'" :class="activeTab === 'reviews' ? 'text-red-500 font-extrabold' : 'text-gray-500'" class="px-3 py-2 text-left hover:text-red-500 focus:outline-none">Reviews</button>
            </nav>

            <!-- Tab Content -->
            <div class="flex-grow">
                
                <!-- Tab: Profile Info & Avatar Upload -->
                <div x-show="activeTab === 'info'" class="space-y-8" x-cloak>
                    <!-- Avatar Upload -->
                    <div class="border border-[#e5e5e5] dark:border-[#262626] p-6 bg-gray-50/50 dark:bg-[#151515]/30 flex flex-col sm:flex-row items-center gap-6"
                         x-data="{ avatarPreview: null }">
                        <div class="relative w-20 h-20 rounded-full overflow-hidden border border-gray-300 dark:border-[#262626] bg-gray-100 flex-shrink-0">
                            <template x-if="avatarPreview">
                                <img :src="avatarPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!avatarPreview">
                                @if($user->hasMedia('avatar'))
                                    <img src="{{ $user->getFirstMediaUrl('avatar') }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-full h-full text-gray-400 p-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path></svg>
                                @endif
                            </template>
                        </div>
                        <div class="flex-grow text-center sm:text-left">
                            <h3 class="text-xs font-bold uppercase tracking-wider mb-1">{{ __('Profile Picture') }}</h3>
                            <p class="text-[10px] text-gray-400 mb-4">Supported formats: JPG, PNG. Max size: 2MB.</p>
                            
                            <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3">
                                @csrf
                                <label class="bg-white dark:bg-black border border-gray-200 dark:border-[#262626] px-4 py-2 text-xs font-bold uppercase tracking-wider cursor-pointer hover:border-red-500 transition-colors">
                                    {{ __('Choose File') }}
                                    <input type="file" name="avatar" class="hidden" accept="image/*" @change="
                                        const file = $event.target.files[0];
                                        if(file) {
                                            avatarPreview = URL.createObjectURL(file);
                                        }
                                    ">
                                </label>
                                <button type="submit" class="bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors">
                                    {{ __('Save') }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Edit Info Form -->
                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4 max-w-lg">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Full Name') }}</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                            <div>
                                <label for="email" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Email Address') }}</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Phone Number') }}</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                        </div>

                        <hr class="border-gray-200 dark:border-[#262626] my-6">
                        
                        <h4 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">{{ __('Change Password') }}</h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('New Password') }}</label>
                                <input type="password" id="password" name="password" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Confirm New Password') }}</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                        </div>

                        <button type="submit" class="bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-6 py-2.5 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                            {{ __('Update Profile') }}
                        </button>
                    </form>

                    <!-- Permanent Delete Account Option -->
                    <div class="pt-8 border-t border-red-200 dark:border-red-950/50" x-data="{ confirmDelete: false }">
                        <h4 class="text-xs font-bold uppercase tracking-widest text-red-500 mb-2">Delete Account</h4>
                        <p class="text-[10px] text-gray-500 mb-4">Once you delete your account, all data will be permanently cleared from the database.</p>
                        
                        <button type="button" @click="confirmDelete = true" class="bg-red-500 text-white px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-red-600 transition-colors">
                            Permanently Delete Account
                        </button>

                        <!-- Alpine Confirm Modal Overlay -->
                        <div x-show="confirmDelete" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex justify-center items-center p-4" x-cloak>
                            <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 max-w-md w-full text-center">
                                <h3 class="text-sm font-bold uppercase tracking-widest text-red-500 mb-2">Are you absolutely sure?</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-6">This action will delete your account permanently. All of your reviews, order details, and addresses will be gone.</p>
                                
                                <form action="{{ route('profile.delete') }}" method="POST" class="flex justify-center gap-4">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-6 py-2 text-xs font-bold uppercase tracking-wider hover:bg-red-600 transition-colors">
                                        Yes, Delete
                                    </button>
                                    <button type="button" @click="confirmDelete = false" class="bg-gray-100 dark:bg-[#1e1e1e] border border-gray-200 dark:border-[#262626] px-6 py-2 text-xs font-bold uppercase tracking-wider hover:bg-gray-200 transition-colors">
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Order History -->
                <div x-show="activeTab === 'orders'" class="space-y-4" x-cloak>
                    @forelse($orders as $order)
                        <div class="border border-[#e5e5e5] dark:border-[#262626] p-4 bg-gray-50/20">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 border-b border-[#e5e5e5] dark:border-[#262626] pb-2 mb-3">
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Order Tracking Number</span>
                                    <h4 class="text-xs font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $order->tracking_number }}</h4>
                                </div>
                                <div class="text-right sm:text-right">
                                    <span class="block text-[10px] text-gray-400 uppercase tracking-wider">{{ $order->created_at->format('M d, Y') }}</span>
                                    <span class="inline-block bg-indigo-50 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-400 px-2 py-0.5 text-[8px] font-bold uppercase tracking-wider mt-0.5">
                                        {{ $order->status }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span>Total Price: <strong>{{ number_format($order->total_price, 2) }} MAD</strong></span>
                                <a href="{{ route('orders.track', $order->tracking_number) }}" class="text-red-500 font-bold hover:underline">Track Delivery Status</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-500 uppercase py-6">You haven't placed any orders yet.</p>
                    @endforelse
                </div>

                <!-- Tab: Addresses -->
                <div x-show="activeTab === 'addresses'" class="space-y-6" x-cloak>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($addresses as $addr)
                            <div class="border border-[#e5e5e5] dark:border-[#262626] p-4 relative">
                                <div class="flex justify-between items-center mb-2">
                                    <h4 class="text-xs font-bold uppercase tracking-wider">{{ $addr->label }}</h4>
                                    @if($addr->is_default)
                                        <span class="bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 text-[8px] font-bold uppercase px-1.5 py-0.5">Default</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 leading-normal">
                                    {{ $addr->address_line1 }}<br>
                                    @if($addr->address_line2){{ $addr->address_line2 }}<br>@endif
                                    {{ $addr->city }}, {{ $addr->postal_code }}<br>
                                    {{ $addr->country }}
                                </p>
                                <form action="{{ route('profile.addresses.destroy', $addr) }}" method="POST" class="absolute top-4 right-4">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-500 focus:outline-none">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <!-- Add Address Form -->
                    <div class="border border-[#e5e5e5] dark:border-[#262626] p-6 max-w-lg">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] border-b border-[#e5e5e5] dark:border-[#262626] pb-3 mb-4">Add New Address</h3>
                        <form action="{{ route('profile.addresses.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="label" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">Label (e.g. Home, Office)</label>
                                <input type="text" id="label" name="label" required placeholder="Home" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                            <div>
                                <label for="address_line1" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">Address Line 1</label>
                                <input type="text" id="address_line1" name="address_line1" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                            <div>
                                <label for="address_line2" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">Address Line 2 (Optional)</label>
                                <input type="text" id="address_line2" name="address_line2" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="city" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">City</label>
                                    <input type="text" id="city" name="city" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                                </div>
                                <div>
                                    <label for="postal_code" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">Postal Code</label>
                                    <input type="text" id="postal_code" name="postal_code" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                                </div>
                            </div>
                            <div>
                                <label for="country" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">Country</label>
                                <input type="text" id="country" name="country" required value="Morocco" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="is_default" name="is_default" value="1" class="h-3 w-3 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <label for="is_default" class="ml-2 text-[9px] uppercase tracking-widest text-gray-400 font-bold select-none">Set as Default Address</label>
                            </div>
                            <button type="submit" class="bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-6 py-2.5 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                                Save Address
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tab: Wishlist -->
                <div x-show="activeTab === 'wishlist'" class="space-y-4" x-cloak>
                    @if($wishlist->isEmpty())
                        <p class="text-xs text-gray-500 uppercase py-6">Your wishlist is empty.</p>
                    @else
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($wishlist as $product)
                                @include('partials.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Tab: Reviews -->
                <div x-show="activeTab === 'reviews'" class="space-y-4" x-cloak>
                    <!-- Items Ready for Review -->
                    @if($readyForReviewProducts->isNotEmpty())
                        <div class="mb-8">
                            <h3 class="text-sm font-bold uppercase tracking-tight mb-4 border-b border-[#e5e5e5] dark:border-[#262626] pb-2">{{ __('Items ready for review') }} ({{ $readyForReviewProducts->count() }})</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($readyForReviewProducts as $product)
                                    <div class="border border-[#e5e5e5] dark:border-[#262626] p-4 bg-gray-50/10 flex items-center gap-4">
                                        @if($product->hasMedia('gallery'))
                                            <img src="{{ $product->getFirstMediaUrl('gallery') }}" class="w-16 h-16 object-cover border border-[#e5e5e5] dark:border-[#262626]">
                                        @else
                                            <div class="w-16 h-16 bg-gray-200 dark:bg-gray-800 flex items-center justify-center">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                        <div class="flex-grow">
                                            <h4 class="text-xs font-bold uppercase tracking-tight mb-2">
                                                <a href="{{ route('products.show', $product) }}" class="hover:text-red-500 transition-colors">{{ $product->name }}</a>
                                            </h4>
                                            <a href="{{ route('products.show', $product) }}" class="inline-block text-[10px] bg-red-500 text-white px-3 py-1.5 uppercase font-bold tracking-wider hover:bg-red-600 transition-colors">{{ __('Write a review') }}</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <h3 class="text-sm font-bold uppercase tracking-tight mb-4 border-b border-[#e5e5e5] dark:border-[#262626] pb-2">{{ __('Reviews Written') }}</h3>
                    @forelse($reviews as $rev)
                        <div class="border border-[#e5e5e5] dark:border-[#262626] p-4 bg-gray-50/10">
                            <h4 class="text-xs font-bold uppercase tracking-tight mb-1">
                                <a href="{{ route('products.show', $rev->product) }}" class="hover:text-red-500 transition-colors">{{ $rev->product->name }}</a>
                            </h4>
                            <div class="flex text-amber-400 mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'fill-current' : 'text-gray-300 dark:text-gray-700 fill-none stroke-current' }}" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.246.577 1.812l-3.97 2.887a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.97-2.887a1 1 0 00-1.176 0l-3.97 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118l-3.97-2.888c-.784-.57-.385-1.812.577-1.812h4.907a1 1 0 00.95-.69l1.519-4.674z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-xs text-gray-500">{{ $rev->comment }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-500 uppercase py-6">You haven't written any reviews yet.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
