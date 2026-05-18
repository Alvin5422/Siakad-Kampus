@php
    $baakEmail = \App\Models\AppSetting::value('campus_email');
    $baakPhone = \App\Models\AppSetting::value('campus_phone');
@endphp

<div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 shadow-sm">
    <h3 class="text-sm font-bold">Masalah Login?</h3>
    <ul class="mt-3 space-y-2">
        <li class="flex gap-2">
            <span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span>
            <span>Gunakan fitur <span class="font-semibold">Lupa Password</span> jika Anda tidak ingat password akun.</span>
        </li>
        <li class="flex gap-2">
            <span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span>
            <span>Cek inbox dan folder spam setelah meminta link reset password.</span>
        </li>
        <li class="flex gap-2">
            <span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span>
            <span>Jika email reset tidak masuk, akun nonaktif, atau role tidak sesuai, hubungi BAAK atau superadmin kampus.</span>
        </li>
    </ul>

    @if(filled($baakEmail) || filled($baakPhone))
        <div class="mt-4 rounded-xl border border-amber-300/60 bg-white/70 p-3 text-xs text-amber-950">
            <p class="font-semibold">Kontak bantuan kampus</p>
            @if(filled($baakEmail))
                <p class="mt-1">Email: {{ $baakEmail }}</p>
            @endif
            @if(filled($baakPhone))
                <p>Kontak: {{ $baakPhone }}</p>
            @endif
        </div>
    @endif
</div>
