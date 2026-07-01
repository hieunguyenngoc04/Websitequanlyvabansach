@extends('layouts.client')

@section('title', 'Thanh toán - ' . ($settings['site_name'] ?? 'Tri Thức Books'))

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Hoàn tất đặt hàng</h1>
        <nav class="mt-2" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-[11px] font-bold uppercase tracking-tight text-gray-400">
                <li><a href="{{ route('home') }}" class="hover:text-primary-800 transition-colors">Trang chủ</a></li>
                <li><svg class="h-2 w-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li><a href="{{ route('cart.index') }}" class="hover:text-primary-800 transition-colors">Giỏ hàng</a></li>
                <li><svg class="h-2 w-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li class="text-primary-800">Thanh toán</li>
            </ol>
        </nav>
    </div>
</div>

<main class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    @if(session('error'))
        <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-700 rounded text-sm font-bold flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        @csrf
        
        <!-- Left Side: Shipping & Payment -->
        <div class="lg:col-span-8 space-y-10">
            <!-- Section 1: Shipping Information -->
            <section>
                <div class="flex items-baseline gap-3 mb-6 border-b border-gray-200 pb-2">
                    <span class="text-[14px] font-extrabold text-primary-800 uppercase tracking-widest">01</span>
                    <h2 class="text-[14px] font-extrabold text-gray-900 uppercase tracking-widest">Thông tin giao hàng</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-1">
                        <label for="shipping_name" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Họ và tên người nhận</label>
                        <input type="text" name="shipping_name" id="shipping_name" value="{{ old('shipping_name', auth()->user()->name ?? '') }}" placeholder="Ví dụ: Nguyễn Văn A"
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300">
                        @error('shipping_name') <p class="mt-1 text-[10px] font-bold text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label for="shipping_phone" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Số điện thoại</label>
                        <input type="text" name="shipping_phone" id="shipping_phone" value="{{ old('shipping_phone', auth()->user()->phone ?? '') }}" placeholder="Ví dụ: 0912345678"
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300">
                        @error('shipping_phone') <p class="mt-1 text-[10px] font-bold text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tỉnh/Thành phố -->
                    <div class="md:col-span-1">
                        <label for="province_select" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Tỉnh / Thành phố <span class="text-red-500">*</span></label>
                        <select id="province_select" class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900">
                            <option value="">Chọn Tỉnh / Thành phố</option>
                        </select>
                    </div>

                    <!-- Quận/Huyện -->
                    <div class="md:col-span-1">
                        <label for="district_select" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Quận / Huyện <span class="text-red-500">*</span></label>
                        <select id="district_select" class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900" disabled>
                            <option value="">Chọn Quận / Huyện</option>
                        </select>
                    </div>

                    <!-- Phường/Xã -->
                    <div class="md:col-span-1">
                        <label for="ward_select" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Phường / Xã <span class="text-red-500">*</span></label>
                        <select id="ward_select" class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900" disabled>
                            <option value="">Chọn Phường / Xã</option>
                        </select>
                    </div>

                    <!-- Số nhà/Tên đường -->
                    <div class="md:col-span-1">
                        <label for="street_address" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Số nhà, tên đường <span class="text-red-500">*</span></label>
                        <input type="text" id="street_address" placeholder="Ví dụ: 123 Đường Láng"
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300">
                    </div>

                    <!-- Hidden combined address input -->
                    <input type="hidden" name="shipping_address" id="shipping_address" value="{{ old('shipping_address') }}">
                    
                    <div class="md:col-span-2">
                        <!-- Display merged address preview -->
                        <div class="p-3 bg-gray-50 rounded border border-dashed border-gray-200 text-xs font-bold text-gray-600">
                            Địa chỉ giao hàng: <span id="address_preview" class="text-primary-800 font-extrabold italic">{{ old('shipping_address', 'Chưa xác định') }}</span>
                        </div>
                        @error('shipping_address') <p class="mt-1 text-[10px] font-bold text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="order_note" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Ghi chú (tùy chọn)</label>
                        <textarea name="order_note" id="order_note" rows="1" placeholder="Yêu cầu đặc biệt về giao hàng, thời gian nhận..."
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300">{{ old('order_note') }}</textarea>
                    </div>
                </div>
            </section>

            <!-- Section 2: Shipping Methods -->
            <section>
                <div class="flex items-center justify-between mb-6 border-b border-gray-200 pb-2">
                    <div class="flex items-baseline gap-3">
                        <span class="text-[14px] font-extrabold text-primary-800 uppercase tracking-widest">02</span>
                        <h2 class="text-[14px] font-extrabold text-gray-900 uppercase tracking-widest">Phương thức vận chuyển</h2>
                    </div>
                    @if($isFreeShipping)
                        <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-1 rounded uppercase tracking-tight flex items-center gap-1.5 animate-pulse">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            Miễn phí vận chuyển (Đơn > 500k)
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($shippingMethods as $method)
                        <label class="relative flex cursor-pointer rounded border border-gray-200 bg-white p-4 hover:border-primary-800 transition-all group">
                            <input type="radio" name="shipping_method_id" value="{{ $method->id }}" class="sr-only" {{ $loop->first ? 'checked' : '' }} onchange="updateTotal({{ $method->cost }})">
                            <div class="flex flex-col w-full">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center gap-2">
                                        @if($method->logo_url)
                                            <img src="{{ $method->logo_url }}" alt="{{ $method->name }}" class="h-6 w-auto object-contain bg-white rounded p-0.5 border border-gray-50">
                                        @endif
                                        <span class="text-[13px] font-bold text-gray-900 uppercase tracking-tight">{{ $method->name }}</span>
                                    </div>
                                    <div class="text-right">
                                        @if($isFreeShipping)
                                            <span class="text-[11px] font-bold text-gray-400 line-through mr-1 opacity-50">{{ number_format($method->getRawOriginal('cost')) }}đ</span>
                                            <span class="text-[13px] font-extrabold text-green-600 uppercase">Miễn phí</span>
                                        @else
                                            <span class="text-[13px] font-bold text-primary-800">{{ number_format($method->cost) }}đ</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-[11px] font-medium text-gray-400 leading-snug">{{ $method->description }}</p>
                            </div>
                            <div class="absolute inset-0 border-2 border-transparent group-has-[:checked]:border-primary-800 rounded transition-all pointer-events-none"></div>
                        </label>
                    @endforeach
                </div>
                @error('shipping_method_id') <p class="mt-2 text-[10px] font-bold text-red-500">{{ $message }}</p> @enderror
            </section>

            <!-- Section 3: Payment Methods -->
            <section>
                <div class="flex items-baseline gap-3 mb-6 border-b border-gray-200 pb-2">
                    <span class="text-[14px] font-extrabold text-primary-800 uppercase tracking-widest">03</span>
                    <h2 class="text-[14px] font-extrabold text-gray-900 uppercase tracking-widest">Hình thức thanh toán</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="relative flex cursor-pointer rounded border border-gray-200 bg-white p-4 hover:border-primary-800 transition-all group">
                        <input type="radio" name="payment_method" value="COD" class="sr-only" checked>
                        <div class="flex items-center gap-3 w-full">
                            <div class="h-8 w-8 rounded bg-gray-50 flex items-center justify-center text-gray-400 group-has-[:checked]:text-primary-800 transition-colors">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <span class="text-[12px] font-bold text-gray-900 uppercase tracking-tight">Thanh toán khi nhận hàng (COD)</span>
                        </div>
                        <div class="absolute inset-0 border-2 border-transparent group-has-[:checked]:border-primary-800 rounded transition-all pointer-events-none"></div>
                    </label>

                    <label class="relative flex cursor-pointer rounded border border-gray-200 bg-white p-4 hover:border-primary-800 transition-all group">
                        <input type="radio" name="payment_method" value="VNPay" class="sr-only">
                        <div class="flex items-center gap-3 w-full">
                            <div class="h-8 w-8 rounded bg-gray-50 flex items-center justify-center group-has-[:checked]:bg-primary-50 transition-colors">
                                <span class="text-[10px] font-extrabold italic text-blue-600">VN</span><span class="text-[10px] font-extrabold italic text-red-600">Pay</span>
                            </div>
                            <span class="text-[12px] font-bold text-gray-900 uppercase tracking-tight">Ví VNPay / Thẻ ngân hàng</span>
                        </div>
                        <div class="absolute inset-0 border-2 border-transparent group-has-[:checked]:border-primary-800 rounded transition-all pointer-events-none"></div>
                    </label>
                </div>
            </section>
        </div>

        <!-- Right Side: Order Summary -->
        <div class="lg:col-span-4">
            <div class="bg-gray-50 rounded border border-gray-200 p-6 sticky top-32">
                <h2 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-widest border-b border-gray-200 pb-2 mb-6">Tóm tắt đơn hàng</h2>

                <div class="flow-root mb-6 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                    <ul role="list" class="space-y-4">
                        @foreach($cart as $id => $item)
                            <li class="flex gap-4">
                                <div class="h-16 w-12 flex-shrink-0 overflow-hidden rounded border border-gray-100 bg-white">
                                    @php $imgUrl = str_starts_with($item['cover_image'], 'http') ? $item['cover_image'] : asset('storage/' . $item['cover_image']); @endphp
                                    <img src="{{ $imgUrl }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-[12px] font-bold text-gray-900 line-clamp-1 uppercase leading-tight mb-1">{{ $item['title'] }}</h3>
                                    <div class="flex justify-between items-baseline">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase">SL: <span class="text-primary-800">{{ $item['quantity'] }}</span></p>
                                        <p class="text-[13px] font-bold text-gray-900">{{ number_format($item['price'] * $item['quantity']) }}đ</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="space-y-3 border-t border-gray-200 pt-4">
                    <div class="flex items-center justify-between text-[13px]">
                        <span class="text-gray-500">Tạm tính:</span>
                        <span class="font-bold text-gray-900">{{ number_format($total) }}đ</span>
                    </div>
                    @if($discount > 0)
                    <div class="flex items-center justify-between text-[13px] text-green-600">
                        <span class="flex items-center gap-1.5">Mã giảm giá ({{ $coupon['code'] }}):</span>
                        <span class="font-bold">-{{ number_format($discount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex items-center justify-between text-[13px]">
                        <span class="text-gray-500">Phí vận chuyển:</span>
                        <span class="font-bold {{ $isFreeShipping ? 'text-green-600' : 'text-primary-800' }}" id="shipping_cost_display">
                            @if($isFreeShipping)
                                Miễn phí
                            @else
                                {{ number_format($shippingMethods->first()->cost ?? 0) }}đ
                            @endif
                        </span>
                    </div>
                    <div class="pt-3 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-[13px] font-bold text-gray-900 uppercase tracking-tight">Tổng thanh toán:</span>
                        <span class="text-2xl font-extrabold text-primary-800 tracking-tight" id="total_amount_display">
                            {{ number_format($finalTotal + ($isFreeShipping ? 0 : ($shippingMethods->first()->cost ?? 0))) }}đ
                        </span>
                    </div>
                </div>

                <button type="submit" class="mt-8 w-full bg-primary-800 text-white font-bold py-3.5 rounded hover:bg-primary-900 transition-all uppercase text-[12px] tracking-wider">
                    Xác nhận đặt hàng
                </button>
                
                <p class="mt-4 text-center text-[10px] font-bold text-gray-400 leading-relaxed uppercase tracking-tight">
                    Thông tin của bạn được bảo mật tuyệt đối.
                </p>
            </div>
        </div>
    </form>
</main>
@endsection

@section('scripts')
<script>
    const finalTotalBase = {{ $finalTotal }};
    const isFreeShipping = {{ $isFreeShipping ? 'true' : 'false' }};
    
    function updateTotal(cost) {
        const costDisplay = document.getElementById('shipping_cost_display');
        const totalDisplay = document.getElementById('total_amount_display');
        
        if (cost === 0 || isFreeShipping) {
            costDisplay.textContent = 'Miễn phí';
            costDisplay.classList.remove('text-primary-800');
            costDisplay.classList.add('text-green-600');
            
            const displayTotal = finalTotalBase.toLocaleString('vi-VN') + 'đ';
            totalDisplay.textContent = displayTotal;
        } else {
            const displayCost = cost.toLocaleString('vi-VN') + 'đ';
            const displayTotal = (finalTotalBase + cost).toLocaleString('vi-VN') + 'đ';
            
            costDisplay.textContent = displayCost;
            costDisplay.classList.remove('text-green-600');
            costDisplay.classList.add('text-primary-800');
            totalDisplay.textContent = displayTotal;
        }
    }

    // Provinces/Districts/Wards API Logic
    document.addEventListener('DOMContentLoaded', function() {
        const provinceSelect = document.getElementById('province_select');
        const districtSelect = document.getElementById('district_select');
        const wardSelect = document.getElementById('ward_select');
        const streetAddress = document.getElementById('street_address');
        const shippingAddressHidden = document.getElementById('shipping_address');
        const addressPreview = document.getElementById('address_preview');

        // Load provinces
        fetch('https://esgoo.net/api-tinhthanh/1/0.htm')
            .then(res => res.json())
            .then(data => {
                if (data.error === 0) {
                    data.data.forEach(prov => {
                        const opt = document.createElement('option');
                        opt.value = prov.id;
                        opt.dataset.name = prov.name;
                        opt.textContent = prov.name;
                        provinceSelect.appendChild(opt);
                    });
                }
            })
            .catch(err => console.error("Error loading provinces:", err));

        provinceSelect.addEventListener('change', function() {
            const provId = this.value;
            districtSelect.innerHTML = '<option value="">Chọn Quận / Huyện</option>';
            districtSelect.disabled = true;
            wardSelect.innerHTML = '<option value="">Chọn Phường / Xã</option>';
            wardSelect.disabled = true;
            
            if (provId) {
                fetch(`https://esgoo.net/api-tinhthanh/2/${provId}.htm`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.error === 0) {
                            data.data.forEach(dist => {
                                const opt = document.createElement('option');
                                opt.value = dist.id;
                                opt.dataset.name = dist.full_name;
                                opt.textContent = dist.full_name;
                                districtSelect.appendChild(opt);
                            });
                            districtSelect.disabled = false;
                        }
                    })
                    .catch(err => console.error("Error loading districts:", err));
            }
            updateCombinedAddress();
        });

        districtSelect.addEventListener('change', function() {
            const distId = this.value;
            wardSelect.innerHTML = '<option value="">Chọn Phường / Xã</option>';
            wardSelect.disabled = true;
            
            if (distId) {
                fetch(`https://esgoo.net/api-tinhthanh/3/${distId}.htm`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.error === 0) {
                            data.data.forEach(ward => {
                                const opt = document.createElement('option');
                                opt.value = ward.id;
                                opt.dataset.name = ward.full_name;
                                opt.textContent = ward.full_name;
                                wardSelect.appendChild(opt);
                            });
                            wardSelect.disabled = false;
                        }
                    })
                    .catch(err => console.error("Error loading wards:", err));
            }
            updateCombinedAddress();
        });

        wardSelect.addEventListener('change', updateCombinedAddress);
        streetAddress.addEventListener('input', updateCombinedAddress);

        function updateCombinedAddress() {
            const provOpt = provinceSelect.options[provinceSelect.selectedIndex];
            const distOpt = districtSelect.options[districtSelect.selectedIndex];
            const wardOpt = wardSelect.options[wardSelect.selectedIndex];
            
            const provName = provOpt && provOpt.value ? provOpt.dataset.name : '';
            const distName = distOpt && distOpt.value ? distOpt.dataset.name : '';
            const wardName = wardOpt && wardOpt.value ? wardOpt.dataset.name : '';
            const street = streetAddress.value.trim();
            
            let parts = [];
            if (street) parts.push(street);
            if (wardName) parts.push(wardName);
            if (distName) parts.push(distName);
            if (provName) parts.push(provName);
            
            const combined = parts.join(', ');
            
            if (combined) {
                shippingAddressHidden.value = combined;
                addressPreview.textContent = combined;
            } else {
                shippingAddressHidden.value = '';
                addressPreview.textContent = 'Chưa xác định';
            }
        }
    });
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 3px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
</style>
@endsection
