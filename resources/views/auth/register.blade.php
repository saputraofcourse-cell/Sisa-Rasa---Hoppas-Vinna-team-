@extends('layouts.app', ['title' => 'Daftar Akun Baru'])

@section('content')
<div class="max-w-xl mx-auto mt-6 mb-12 px-4 sm:px-0">
    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Bergabung dengan SisaRasa</h1>
            <p class="text-sm text-slate-500 mt-1">Pilih peran akun Anda untuk memulai gerakan hemat & cegah food waste</p>
        </div>

        @if($errors->any())
            <div class="p-4 mb-5 text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-2xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" id="registerForm" class="space-y-5">
            @csrf

            <!-- Role Selector Tabs -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Saya mendaftar sebagai:</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="buyer" class="sr-only peer" {{ old('role', $defaultRole) === 'buyer' ? 'checked' : '' }} onchange="toggleMerchantFields(false)">
                        <div class="p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-emerald-600 peer-checked:bg-emerald-50/60 transition-all flex flex-col items-center text-center gap-2">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <span class="block text-sm font-bold text-slate-900">Pembeli</span>
                                <span class="block text-[11px] text-slate-500">Mencari & membeli makanan hemat</span>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="merchant" class="sr-only peer" {{ old('role', $defaultRole) === 'merchant' ? 'checked' : '' }} onchange="toggleMerchantFields(true)">
                        <div class="p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-amber-600 peer-checked:bg-amber-50/60 transition-all flex flex-col items-center text-center gap-2">
                            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <div>
                                <span class="block text-sm font-bold text-slate-900">Pemilik Usaha</span>
                                <span class="block text-[11px] text-slate-500">Menjual surplus makanan usaha</span>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Basic User Info -->
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap Pemilik</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        placeholder="Budi Santoso"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="nama@email.com"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">No. Telepon / WhatsApp</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                            placeholder="08123456789"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                placeholder="Minimal 6 karakter"
                                class="w-full pl-4 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">
                            <button type="button" onclick="toggleRegPassword('password', 'regPassIcon')"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                                <i id="regPassIcon" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Sandi</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="Ulangi sandi"
                                class="w-full pl-4 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">
                            <button type="button" onclick="toggleRegPassword('password_confirmation', 'regPassConfirmIcon')"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                                <i id="regPassConfirmIcon" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Merchant Additional Fields -->
            <div id="merchantSection" class="{{ old('role', $defaultRole) === 'merchant' ? '' : 'hidden' }} pt-5 border-t border-slate-200 space-y-4">
                <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 text-amber-900 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-amber-600 text-base"></i>
                    <span>Usaha baru akan melalui proses peninjauan dan verifikasi oleh Admin SisaRasa sebelum dapat menerbitkan penawaran aktif.</span>
                </div>

                <div>
                    <label for="store_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Usaha</label>
                    <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}"
                        placeholder="Contoh: Roti Berkah Artisan Bakery"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 text-sm outline-none">
                </div>

                <!-- Jadwal Harian & Jam Operasional Usaha -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            <i class="fa-regular fa-calendar-days text-amber-600 mr-1"></i> Jadwal Hari Operasional Usaha
                        </label>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="selectOperatingDays(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])"
                                class="px-2 py-1 text-[10px] font-bold rounded-lg bg-emerald-100 text-emerald-800 hover:bg-emerald-200">Setiap Hari</button>
                            <button type="button" onclick="selectOperatingDays(['Senin','Selasa','Rabu','Kamis','Jumat'])"
                                class="px-2 py-1 text-[10px] font-bold rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300">Senin - Jumat</button>
                        </div>
                    </div>

                    @php
                        $daysList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                        $selectedDays = old('operating_days', $daysList);
                    @endphp
                    <div class="flex flex-wrap gap-2">
                        @foreach($daysList as $day)
                            <label class="cursor-pointer">
                                <input type="checkbox" name="operating_days[]" value="{{ $day }}" class="sr-only peer reg-day-checkbox"
                                    {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                                <span class="inline-block px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-600 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 transition-all">
                                    {{ $day }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div>
                        <label for="operating_hours" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jam Operasional Usaha</label>
                        <input type="text" id="operating_hours" name="operating_hours" value="{{ old('operating_hours', '09:00 - 21:00 WIB') }}"
                            placeholder="09:00 - 21:00 WIB"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 text-sm outline-none bg-white">
                    </div>
                </div>

                <!-- Alamat Lengkap Terstruktur -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            <i class="fa-solid fa-location-dot text-emerald-600 mr-1"></i> Alamat Lengkap Usaha
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="detectMerchantGPS()" id="merchantGpsBtn"
                                class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-[11px] transition-all flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-crosshairs"></i>
                                <span>Gunakan GPS Saya</span>
                            </button>
                            <button type="button" onclick="geocodeStructuredAddress()" id="searchMapBtn"
                                class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold rounded-xl text-[11px] transition-all flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-magnifying-glass-location"></i>
                                <span>Cari di Peta</span>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="province" class="block text-[11px] font-bold text-slate-600 mb-1">Provinsi</label>
                            <input type="text" id="province" name="province" value="{{ old('province') }}"
                                placeholder="Contoh: JAWA BARAT"
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-amber-500 text-xs outline-none bg-white">
                        </div>
                        <div>
                            <label for="city" class="block text-[11px] font-bold text-slate-600 mb-1">Kota / Kabupaten</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}"
                                placeholder="Contoh: KAB. SUBANG"
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-amber-500 text-xs outline-none bg-white">
                        </div>
                        <div>
                            <label for="district" class="block text-[11px] font-bold text-slate-600 mb-1">Kecamatan</label>
                            <input type="text" id="district" name="district" value="{{ old('district') }}"
                                placeholder="Contoh: SUBANG"
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-amber-500 text-xs outline-none bg-white">
                        </div>
                        <div>
                            <label for="postal_code" class="block text-[11px] font-bold text-slate-600 mb-1">Kode Pos</label>
                            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}"
                                placeholder="Contoh: 41211"
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-amber-500 text-xs outline-none bg-white font-mono">
                        </div>
                    </div>

                    <div>
                        <label for="street_address" class="block text-[11px] font-bold text-slate-600 mb-1">Nama Jalan, Gedung, No. Rumah / Daerah Spesifik</label>
                        <textarea id="street_address" name="street_address" rows="2"
                            placeholder="Contoh: Jalan Mayor Dedeng Cimerta Gg Palasari, RT.20/RW.7, Pasirkareumbi, Subang"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-amber-500 text-xs outline-none bg-white">{{ old('street_address') }}</textarea>
                    </div>

                    <div>
                        <label for="address_detail" class="block text-[11px] font-bold text-slate-600 mb-1">Detail Lainnya (Cth: Blok / Unit No., Patokan)</label>
                        <input type="text" id="address_detail" name="address_detail" value="{{ old('address_detail') }}"
                            placeholder="Contoh: Sebelah Warung Bu Oyon / Ruko Hijau"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-amber-500 text-xs outline-none bg-white">
                    </div>
                </div>

                <!-- Coordinates Picker Map -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Titik Koordinat Lokasi Usaha (Peta)</label>
                        <span class="text-[11px] text-amber-600 font-semibold">Klik peta, seret pin, atau pakai GPS</span>
                    </div>
                    <div id="registerMap" class="w-full h-56 rounded-2xl border border-slate-300 shadow-inner"></div>
                    <div class="grid grid-cols-2 gap-2 mt-2">
                        <div>
                            <span class="text-[10px] text-slate-500">Latitude:</span>
                            <input type="text" id="latitude" name="latitude" value="{{ old('latitude', '-6.2289123') }}" readonly
                                class="w-full px-2.5 py-1 text-xs bg-slate-100 rounded-lg border border-slate-200 font-mono">
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-500">Longitude:</span>
                            <input type="text" id="longitude" name="longitude" value="{{ old('longitude', '106.8528456') }}" readonly
                                class="w-full px-2.5 py-1 text-xs bg-slate-100 rounded-lg border border-slate-200 font-mono">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 hover:shadow-lg transition-all text-sm flex items-center justify-center gap-2 mt-6">
                <span>Daftar Akun Sekarang</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-6">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="text-emerald-600 font-bold hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
    let mapInitialized = false;
    let registerMap = null;
    let registerMarker = null;

    function toggleRegPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function selectOperatingDays(days) {
        document.querySelectorAll('.reg-day-checkbox').forEach(cb => {
            cb.checked = days.includes(cb.value);
        });
    }

    function toggleMerchantFields(isMerchant) {
        const section = document.getElementById('merchantSection');
        if (isMerchant) {
            section.classList.remove('hidden');
            if (!mapInitialized) {
                initRegisterMap();
            } else {
                setTimeout(() => registerMap.invalidateSize(), 200);
            }
        } else {
            section.classList.add('hidden');
        }
    }

    function setMapPin(lat, lng, zoom = 15) {
        if (!mapInitialized) initRegisterMap();
        registerMarker.setLatLng([lat, lng]);
        registerMap.setView([lat, lng], zoom);
        document.getElementById('latitude').value = parseFloat(lat).toFixed(7);
        document.getElementById('longitude').value = parseFloat(lng).toFixed(7);
    }

    function initRegisterMap() {
        mapInitialized = true;
        const initialLat = parseFloat(document.getElementById('latitude').value) || -6.2289123;
        const initialLng = parseFloat(document.getElementById('longitude').value) || 106.8528456;

        registerMap = L.map('registerMap').setView([initialLat, initialLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(registerMap);

        registerMarker = L.marker([initialLat, initialLng], { draggable: true }).addTo(registerMap);

        registerMarker.on('dragend', function (e) {
            const coord = e.target.getLatLng();
            document.getElementById('latitude').value = coord.lat.toFixed(7);
            document.getElementById('longitude').value = coord.lng.toFixed(7);
        });

        registerMap.on('click', function (e) {
            setMapPin(e.latlng.lat, e.latlng.lng, registerMap.getZoom());
        });
    }

    async function geocodeStructuredAddress() {
        const parts = [
            document.getElementById('street_address').value.trim(),
            document.getElementById('district').value.trim(),
            document.getElementById('city').value.trim(),
            document.getElementById('province').value.trim(),
            document.getElementById('postal_code').value.trim(),
        ].filter(Boolean);

        if (parts.length === 0) {
            alert('Mohon isi minimal Provinsi, Kota/Kabupaten, Kecamatan, atau Nama Jalan terlebih dahulu.');
            return;
        }

        const btn = document.getElementById('searchMapBtn');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mencari...';
        btn.disabled = true;

        try {
            const query = encodeURIComponent(parts.join(', ') + ', Indonesia');
            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=${query}`);
            const data = await res.json();

            if (data && data.length > 0) {
                const zoom = document.getElementById('street_address').value.trim() ? 16 : 13;
                setMapPin(data[0].lat, data[0].lon, zoom);
            } else {
                alert('Lokasi alamat tidak ditemukan di peta. Coba kurangi detail jalan atau sesuaikan nama kota/kecamatan.');
            }
        } catch (err) {
            alert('Gagal mencari lokasi di peta. Periksa koneksi internet Anda.');
        } finally {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }
    }

    function detectMerchantGPS() {
        const btn = document.getElementById('merchantGpsBtn');
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung deteksi lokasi GPS.');
            return;
        }

        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mendeteksi...';
        btn.disabled = true;

        navigator.geolocation.getCurrentPosition(
            async function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                setMapPin(lat, lng, 16);

                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
                    const data = await res.json();
                    if (data && data.address) {
                        const a = data.address;
                        if (a.state && !document.getElementById('province').value) {
                            document.getElementById('province').value = a.state.toUpperCase();
                        }
                        const cityVal = a.city || a.county || a.regency || '';
                        if (cityVal && !document.getElementById('city').value) {
                            document.getElementById('city').value = cityVal.toUpperCase();
                        }
                        const distVal = a.suburb || a.city_district || a.town || a.village || '';
                        if (distVal && !document.getElementById('district').value) {
                            document.getElementById('district').value = distVal.toUpperCase();
                        }
                        if (a.postcode && !document.getElementById('postal_code').value) {
                            document.getElementById('postal_code').value = a.postcode;
                        }
                        if (data.display_name && !document.getElementById('street_address').value) {
                            document.getElementById('street_address').value = a.road
                                ? [a.road, a.neighbourhood || a.suburb || '', cityVal].filter(Boolean).join(', ')
                                : data.display_name;
                        }
                    }
                } catch (e) {
                    // Koordinat tetap terisi meski reverse geocoding gagal
                } finally {
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            },
            function () {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
                alert('Gagal mendeteksi lokasi GPS. Pastikan izin lokasi diaktifkan atau isi alamat secara manual.');
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    document.addEventListener('DOMContentLoaded', function () {
        const isMerchantChecked = document.querySelector('input[name="role"]:checked')?.value === 'merchant';
        if (isMerchantChecked) {
            initRegisterMap();
        }
    });
</script>
@endsection
