<?php

namespace App\Http\Controllers;

use App\Models\TbUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function showRegisterForm()
    {
        return view('register');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $pengguna = TbUser::where('email', $credentials['email'])
            ->first();

        if ($pengguna && Hash::check($credentials['password'], $pengguna->password)) {
            Auth::login($pengguna);
            session()->put('userdata', [
                'id' => $pengguna->id,
                'nama' => $pengguna->nama,
                'email' => $pengguna->email,
                'tanggal_join' => $pengguna->tanggal_join,
            ]);
            return redirect()->intended('dashboard');
        }

        return redirect()->back()->with('error', 'Email atau Password salah');
    }

    public function register(Request $request)
    {

        DB::beginTransaction();

        try {
            $penggunaData = $request->only(['nama', 'email']);
            $penggunaData['password'] = Hash::make($request->password);
            $penggunaData['tanggal_join'] = Carbon::now();

            TbUser::create($penggunaData);

            DB::commit();

            return redirect("login")->with('message', 'Sukses register, silakan login.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data.')->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        session()->forget('userdata');
        return redirect('login');
    }
}
