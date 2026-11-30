@extends('layouts.app', ['title' => 'Profil & Lokasi Usaha'])

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Profil & Lokasi Usaha</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pastikan titik koordinat peta presisi agar pembeli mudah menemukan lokasi usaha Anda</p>
        </div>
        <a href="{{ route('merchant.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if($merchant && $merchant->isNeedsRevision())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-xs flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation text-xl text-rose-600 flex-shrink-0 mt-0.5"></i>
            <div>
                <span class="font-bold block text-sm">Catatan Revisi dari Admin:</span>
                <p class="mt-1 font-medium leading-relaxed">{{ $merchant->rejection_reason }}</p>
                <span class="block mt-1 text-[11px] text-rose-600">Simpan perubahan di bawah untuk mengajukan peninjauan kembali ke admin.</span>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        <form action="{{ route('merchant.profile.update') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="store_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Usaha</label>
                <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $merchant->store_name ?? '') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi Singkat Usaha</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">{{ old('description', $merchant->description ?? '') }}</textarea>
            </div>

            <!-- Jadwal Harian & Jam Operasional Usaha -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        <i class="fa-regular fa-calendar-days text-emerald-600 mr-1"></i> Jadwal Hari Operasional Usaha
                    </label>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="selectProfileDays(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])"
                            class="px-2 py-1 text-[10px] font-bold rounded-lg bg-emerald-100 text-emerald-800 hover:bg-emerald-200">Setiap Hari</button>
                        <button type="button" onclick="selectProfileDays(['Senin','Selasa','Rabu','Kamis','Jumat'])"
                            class="px-2 py-1 text-[10px] font-bold rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300">Senin - Jumat</button>
                    </div>
                </div>

                @php
                    $daysList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                    $existingDays = $merchant?->operating_days ? array_map('trim', explode(',', $merchant->operating_days)) : $daysList;
                    $selectedDays = old('operating_days', $existingDays);
                @endphp
                <div class="flex flex-wrap gap-2">
                    @foreach($daysList as $day)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="operating_days[]" value="{{ $day }}" class="sr-only peer profile-day-checkbox"
                                {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                            <span class="inline-block px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-600 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 transition-all">
                                {{ $day }}
                            </span>
                        </label>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div>
                        <label for="operating_hours" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jam Operasional Usaha</label>
                        <input type="text" id="operating_hours" name="operating_hours" value="{{ old('operating_hours', $merchant->operating_hours ?? '09:00 - 21:00 WIB') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Status Verifikasi</label>
                        <div class="px-4 py-2.5 bg-slate-100 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-700">
                            {{ $merchant->verification_status ?? 'pending' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alamat Lengkap Terstruktur -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        <i class="fa-solid fa-location-dot text-emerald-600 mr-1"></i> Alamat Fisik Lengkap Usaha
                    </span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="detectProfileGPS()" id="profileGpsBtn"
                            class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-[11px] transition-all flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-crosshairs"></i>
                            <span>Gunakan GPS Saya</span>
                        </button>
                        <button type="button" onclick="geocodeProfileAddress()" id="profileSearchMapBtn"
                            class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold rounded-xl text-[11px] transition-all flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-magnifying-glass-location"></i>
                            <span>Cari di Peta</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="province" class="block text-[11px] font-bold text-slate-600 mb-1">Provinsi</label>
                        <input type="text" id="province" name="province" value="{{ old('province', $merchant->province ?? '') }}"
                            placeholder="Contoh: JAWA BARAT"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs outline-none bg-white">
                    </div>
                    <div>
                        <label for="city" class="block text-[11px] font-bold text-slate-600 mb-1">Kota / Kabupaten</label>
                        <input type="text" id="city" name="city" value="{{ old('city', $merchant->city ?? '') }}"
                            placeholder="Contoh: KAB. SUBANG"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs outline-none bg-white">
                    </div>
                    <div>
                        <label for="district" class="block text-[11px] font-bold text-slate-600 mb-1">Kecamatan</label>
                        <input type="text" id="district" name="district" value="{{ old('district', $merchant->district ?? '') }}"
                            placeholder="Contoh: SUBANG"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs outline-none bg-white">
                    </div>
                    <div>
                        <label for="postal_code" class="block text-[11px] font-bold text-slate-600 mb-1">Kode Pos</label>
                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $merchant->postal_code ?? '') }}"
                            placeholder="Contoh: 41211"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs outline-none bg-white font-mono">
                    </div>
                </div>

                <div>
                    <label for="street_address" class="block text-[11px] font-bold text-slate-600 mb-1">Nama Jalan, Gedung, No. Rumah / Daerah Spesifik</label>
                    <textarea id="street_address" name="street_address" rows="2"
                        placeholder="Jalan Mayor Dedeng Cimerta Gg Palasari..."
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs outline-none bg-white">{{ old('street_address', $merchant->street_address ?? ($merchant->address ?? '')) }}</textarea>
                </div>

                <div>
                    <label for="address_detail" class="block text-[11px] font-bold text-slate-600 mb-1">Detail Lainnya (Cth: Blok / Unit No., Patokan)</label>
                    <input type="text" id="address_detail" name="address_detail" value="{{ old('address_detail', $merchant->address_detail ?? '') }}"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs outline-none bg-white">
                </div>
            </div>

            <!-- Coordinate Pin Picker -->
            <div class="space-y-2 pt-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                        <i class="fa-solid fa-map-pin text-emerald-600 mr-1"></i> Titik Lokasi Peta (Latitude & Longitude)
                    </label>
                    <span class="text-[11px] text-emerald-600 font-semibold">Klik peta atau geser pin merah</span>
                </div>

                <div id="merchantProfileMap" class="w-full h-64 rounded-2xl border border-slate-300 shadow-inner z-10"></div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase block mb-1">Latitude</span>
                        <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $merchant->latitude ?? -6.2289123) }}" readonly
                            class="w-full px-3 py-2 text-xs bg-slate-100 font-mono font-bold rounded-xl border border-slate-200 text-slate-700">
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase block mb-1">Longitude</span>
                        <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $merchant->longitude ?? 106.8528456) }}" readonly
                            class="w-full px-3 py-2 text-xs bg-slate-100 font-mono font-bold rounded-xl border border-slate-200 text-slate-700">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <button type="submit" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md transition-all text-sm flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Profil & Lokasi Usaha</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let profileMap = null;
    let profileMarker = null;

    function selectProfileDays(days) {
        document.querySelectorAll('.profile-day-checkbox').forEach(cb => {
            cb.checked = days.includes(cb.value);
        });
    }

    function setProfilePin(lat, lng, zoom = 15) {
        profileMarker.setLatLng([lat, lng]);
        profileMap.setView([lat, lng], zoom);
        document.getElementById('latitude').value = parseFloat(lat).toFixed(7);
        document.getElementById('longitude').value = parseFloat(lng).toFixed(7);
    }

    async function geocodeProfileAddress() {
        const parts = [
            document.getElementById('street_address').value.trim(),
            document.getElementById('district').value.trim(),
            document.getElementById('city').value.trim(),
            document.getElementById('province').value.trim(),
            document.getElementById('postal_code').value.trim(),
        ].filter(Boolean);

        if (parts.length === 0) {
            alert('Isi minimal Provinsi, Kota/Kabupaten, Kecamatan, atau Nama Jalan.');
            return;
        }

        const btn = document.getElementById('profileSearchMapBtn');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mencari...';
        btn.disabled = true;

        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=${encodeURIComponent(parts.join(', ') + ', Indonesia')}`);
            const data = await res.json();
            if (data && data.length > 0) {
                setProfilePin(data[0].lat, data[0].lon, 16);
            } else {
                alert('Alamat tidak ditemukan di peta. Coba kurangi detail atau sesuaikan nama kota.');
            }
        } catch (err) {
            alert('Gagal mencari lokasi di peta.');
        } finally {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }
    }

    function detectProfileGPS() {
        const btn = document.getElementById('profileGpsBtn');
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung GPS.');
            return;
        }
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mendeteksi...';
        btn.disabled = true;

        navigator.geolocation.getCurrentPosition(
            async function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                setProfilePin(lat, lng, 16);
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
                    const data = await res.json();
                    if (data && data.address) {
                        const a = data.address;
                        if (a.state && !document.getElementById('province').value) document.getElementById('province').value = a.state.toUpperCase();
                        const cityVal = a.city || a.county || a.regency || '';
                        if (cityVal && !document.getElementById('city').value) document.getElementById('city').value = cityVal.toUpperCase();
                        const distVal = a.suburb || a.city_district || a.town || a.village || '';
                        if (distVal && !document.getElementById('district').value) document.getElementById('district').value = distVal.toUpperCase();
                        if (a.postcode && !document.getElementById('postal_code').value) document.getElementById('postal_code').value = a.postcode;
                    }
                } catch (e) {}
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            },
            function () {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
                alert('Gagal mendeteksi lokasi GPS.');
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    document.addEventListener('DOMContentLoaded', function () {
        const curLat = parseFloat(document.getElementById('latitude').value) || -6.2289123;
        const curLng = parseFloat(document.getElementById('longitude').value) || 106.8528456;

        profileMap = L.map('merchantProfileMap').setView([curLat, curLng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(profileMap);

        profileMarker = L.marker([curLat, curLng], { draggable: true }).addTo(profileMap);

        profileMarker.on('dragend', function (e) {
            const coord = e.target.getLatLng();
            document.getElementById('latitude').value = coord.lat.toFixed(7);
            document.getElementById('longitude').value = coord.lng.toFixed(7);
        });

        profileMap.on('click', function (e) {
            setProfilePin(e.latlng.lat, e.latlng.lng, profileMap.getZoom());
        });
    });
</script>
@endsection
