@extends('auth.layouts.main')

@section('container')
<div class="bg-gray-100 font-[sans-serif]">
    <div class="min-h-screen flex flex-col items-center justify-center py-6">
      <div class="max-w-md w-full">
        <div class="flex flex-col items-center mb-8">
            <div class="bg-emerald-600 p-4 rounded-2xl shadow-lg mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11 2V4.07283C7.06371 4.55403 4 7.92038 4 12C4 16.0796 7.06371 19.446 11 19.9272V22H13V19.9272C16.9363 19.446 20 16.0796 20 12C20 7.92038 16.9363 4.55403 13 4.07283V2H11ZM13 6.09534V11H17.9047C17.4474 8.52737 15.4726 6.55257 13 6.09534ZM11 6.09534C8.52737 6.55257 6.55257 8.52737 6.09534 11H11V6.09534ZM6.09534 13C6.55257 15.4726 8.52737 17.4474 11 17.9047V13H6.09534ZM13 17.9047C15.4726 17.4474 17.4474 15.4726 17.9047 13H13V17.9047Z" />
                </svg>
            </div>
            <h1 class="text-gray-800 text-center text-3xl font-extrabold tracking-tight">
                POS APOTEK
            </h1>
            <p class="text-gray-500 text-center mt-2">Sistem Informasi Manajemen Apotek</p>
        </div>

        <div class="p-8 rounded-2xl bg-white shadow-xl border border-gray-100">
          <h2 class="text-gray-800 text-center text-2xl font-bold mb-6">Silakan Login</h2>
          <form class="space-y-4" action="{{ url('/login') }}" method="POST">
            @csrf
            <div>
              <label class="text-gray-700 text-sm font-semibold mb-2 block">Email</label>
              <div class="relative flex items-center">
                <input name="email" type="email" required class="w-full text-gray-800 text-sm border border-gray-300 px-4 py-3 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" placeholder="name@example.com" />
                <svg xmlns="http://www.w3.org/2000/svg" fill="#bbb" class="w-4 h-4 absolute right-4" viewBox="0 0 24 24">
                  <path d="M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4M20,18H4V8L12,13L20,8V18M12,11L4,6H20L12,11Z" />
                </svg>
              </div>
            </div>

            <div>
              <label class="text-gray-700 text-sm font-semibold mb-2 block">Password</label>
              <div class="relative flex items-center">
                <input name="password" type="password" required class="w-full text-gray-800 text-sm border border-gray-300 px-4 py-3 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" placeholder="Enter password" />
                <svg xmlns="http://www.w3.org/2000/svg" fill="#bbb" class="w-4 h-4 absolute right-4 cursor-pointer" viewBox="0 0 24 24">
                  <path d="M12,17A2,2 0 0,0 14,15C14,13.89 13.1,13 12,13A2,2 0 0,0 10,15A2,2 0 0,0 12,17M18,8H17V6A5,5 0 0,0 7,6V8H6A2,2 0 0,0 4,10V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V10A2,2 0 0,0 18,8M9,6A3,3 0 0,1 15,6V8H9V6Z" />
                </svg>
              </div>
            </div>

            <div class="pt-4">
              <button type="submit" class="w-full cursor-pointer py-3 px-4 text-sm font-bold tracking-wide rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none shadow-lg shadow-emerald-200 transition-all active:scale-95">
                Login ke Sistem
              </button>
            </div>
           <p class="text-gray-600 text-sm mt-8 text-center">Lupa password? 
              <a href="mailto:neozokop@gmail.com?subject=Lupa%20Password%20POS%20Apotek&body=Halo%20Admin%2C%20saya%20lupa%20password%20akun%20saya.%20Mohon%20bantuannya." class="text-emerald-600 hover:underline ml-1 font-semibold">Hubungi Admin</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
