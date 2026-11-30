<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $rawAdminPhone = User::where('role', 'admin')->whereNotNull('phone')->value('phone') ?? '081299990001';
        $digits = preg_replace('/\D+/', '', $rawAdminPhone);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }
        $waMessage = urlencode('Halo Admin SisaRasa, saya lupa kata sandi akun saya dan mohon bantuan untuk reset kata sandi.');
        $adminWhatsappUrl = "https://wa.me/{$digits}?text={$waMessage}";

        return view('auth.login', compact('adminWhatsappUrl'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->status === 'suspended') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda sedang ditangguhkan (suspended) oleh Administrator SisaRasa.',
                ]);
            }

            $request->session()->regenerate();

            return $this->redirectByRole($user)->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $defaultRole = $request->query('role', 'buyer');
        if (!in_array($defaultRole, ['buyer', 'merchant'])) {
            $defaultRole = 'buyer';
        }

        return view('auth.register', compact('defaultRole'));
    }

    public function register(Request $request)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'role' => ['required', 'in:buyer,merchant'],
        ];

        if ($request->role === 'merchant') {
            $rules['store_name'] = ['required', 'string', 'max:255'];
            $rules['province'] = ['required_without:store_address', 'nullable', 'string', 'max:120'];
            $rules['city'] = ['required_without:store_address', 'nullable', 'string', 'max:120'];
            $rules['district'] = ['required_without:store_address', 'nullable', 'string', 'max:120'];
            $rules['postal_code'] = ['nullable', 'string', 'max:15'];
            $rules['street_address'] = ['required_without:store_address', 'nullable', 'string', 'max:500'];
            $rules['address_detail'] = ['nullable', 'string', 'max:255'];
            $rules['store_address'] = ['nullable', 'string'];
            $rules['latitude'] = ['nullable', 'numeric', 'between:-90,90'];
            $rules['longitude'] = ['nullable', 'numeric', 'between:-180,180'];
            $rules['operating_hours'] = ['nullable', 'string', 'max:100'];
            $rules['operating_days'] = ['nullable', 'array', 'min:1'];
            $rules['operating_days.*'] = ['string', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'];
        }

        $validated = $request->validate($rules);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'status' => 'active',
            'password' => Hash::make($validated['password']),
        ]);

        if ($user->role === 'merchant') {
            $fullAddress = $validated['store_address'] ?? null;
            if (empty($fullAddress)) {
                $parts = array_filter([
                    $validated['street_address'] ?? null,
                    $validated['address_detail'] ?? null,
                    $validated['district'] ?? null,
                    $validated['city'] ?? null,
                    $validated['province'] ?? null,
                    $validated['postal_code'] ?? null,
                ]);
                $fullAddress = implode(', ', $parts);
            }

            $operatingDays = !empty($validated['operating_days'])
                ? implode(', ', $validated['operating_days'])
                : 'Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu';

            Merchant::create([
                'user_id' => $user->id,
                'store_name' => $validated['store_name'],
                'address' => $fullAddress,
                'province' => $validated['province'] ?? null,
                'city' => $validated['city'] ?? null,
                'district' => $validated['district'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'street_address' => $validated['street_address'] ?? null,
                'address_detail' => $validated['address_detail'] ?? null,
                'latitude' => $validated['latitude'] ?? -6.2000000,
                'longitude' => $validated['longitude'] ?? 106.8166667,
                'operating_hours' => $validated['operating_hours'] ?? '09:00 - 21:00 WIB',
                'operating_days' => $operatingDays,
                'verification_status' => 'pending', // Menunggu persetujuan admin
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user)->with(
            'success',
            $user->role === 'merchant'
                ? 'Pendaftaran usaha berhasil! Usaha Anda sedang menunggu proses verifikasi oleh Admin.'
                : 'Pendaftaran berhasil! Selamat menjelajah makanan hemat terdekat di SisaRasa.'
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari akun.');
    }

    protected function redirectByRole(User $user)
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'merchant' => redirect()->route('merchant.dashboard'),
            default => redirect()->route('buyer.home'),
        };
    }
}
