<section id="fitur" class="relative py-20 bg-slate-950 text-white overflow-hidden">

    {{-- Background --}}
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(16,185,129,0.16),transparent_35%)]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        {{-- Header --}}
        <div class="max-w-3xl">
            <p class="text-emerald-300 font-black tracking-widest">
                FITUR AKADEMIK DIGITAL
            </p>

            <h2 class="mt-4 text-4xl md:text-5xl font-black leading-tight">
                Semua kebutuhan akademik dalam satu sistem
            </h2>

            <p class="mt-5 text-slate-300 leading-relaxed">
                SIAKAD STIKS-TAM membantu proses akademik berjalan lebih rapi,
                cepat, dan terkontrol. Karena mengejar tanda tangan manual di lorong
                kampus bukan bentuk transformasi digital.
            </p>
        </div>

        {{-- Grid Fitur --}}
        <div class="mt-14 grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach([
                [
                    'icon' => 'KRS',
                    'title' => 'KRS Online',
                    'desc' => 'Mahasiswa dapat mengisi KRS, memilih kelas, dan memantau status persetujuan akademik.'
                ],
                [
                    'icon' => 'KHS',
                    'title' => 'KHS & Transkrip',
                    'desc' => 'Akses KHS, riwayat nilai, transkrip sementara, dan dokumen akademik secara digital.'
                ],
                [
                    'icon' => 'ABS',
                    'title' => 'Presensi Digital',
                    'desc' => 'Dosen mengelola presensi kelas dan mahasiswa dapat melihat status kehadiran.'
                ],
                [
                    'icon' => 'NIL',
                    'title' => 'Input Nilai',
                    'desc' => 'Dosen menginput nilai tugas, UTS, UAS, dan nilai akhir dengan alur yang lebih terstruktur.'
                ],
                [
                    'icon' => 'CLS',
                    'title' => 'Ruang Kelas Digital',
                    'desc' => 'Materi, tugas kuliah, pengumpulan jawaban, dan monitoring kelas tersedia dalam satu ruang.'
                ],
                [
                    'icon' => 'PDF',
                    'title' => 'Laporan Akademik',
                    'desc' => 'Data akademik dapat dicetak atau diekspor untuk kebutuhan administrasi kampus.'
                ],
            ] as $fitur)

            <div class="group rounded-[2rem] bg-white/5 border border-white/10 backdrop-blur p-6 hover:bg-emerald-400/10 hover:border-emerald-300/30 transition">

                <div class="w-16 h-16 rounded-2xl bg-emerald-400/10 border border-emerald-300/20 flex items-center justify-center text-emerald-300 font-black group-hover:bg-amber-400 group-hover:text-slate-950 transition">
                    {{ $fitur['icon'] }}
                </div>

                <h3 class="mt-6 text-2xl font-black text-white">
                    {{ $fitur['title'] }}
                </h3>

                <p class="mt-4 text-sm text-slate-300 leading-relaxed">
                    {{ $fitur['desc'] }}
                </p>

                <div class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-emerald-400 to-amber-300"></div>

            </div>

            @endforeach

        </div>

    </div>

</section>
