<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">API Docs & Mobile Kit</h1>
                <p class="text-sm text-slate-600">Swagger UI sederhana, spesifikasi OpenAPI, Postman collection, dan environment siap impor.</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">
        <section class="grid gap-4 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Paket Integrasi</h2>
                <p class="mt-2 text-sm text-slate-600">Tim mobile bisa langsung mengunduh file inti tanpa setup manual berulang.</p>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <a href="{{ $specYamlUrl }}" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 hover:bg-emerald-100">
                        OpenAPI YAML
                    </a>
                    <a href="{{ $specJsonUrl }}" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 hover:bg-emerald-100">
                        OpenAPI JSON
                    </a>
                    <a href="{{ $collectionUrl }}" class="rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-800 hover:bg-sky-100">
                        Postman Collection
                    </a>
                    <a href="{{ $localEnvironmentUrl }}" class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800 hover:bg-amber-100">
                        Env Local
                    </a>
                    <a href="{{ $stagingEnvironmentUrl }}" class="rounded-2xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm font-medium text-violet-800 hover:bg-violet-100">
                        Env Staging
                    </a>
                    <a href="{{ $productionEnvironmentUrl }}" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800 hover:bg-rose-100">
                        Env Production
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Cara Pakai Cepat</h2>
                <ol class="mt-4 space-y-3 text-sm text-slate-700">
                    <li>1. Impor `Postman Collection` ke Postman.</li>
                    <li>2. Pilih environment `local`, `staging`, atau `production` sesuai target.</li>
                    <li>3. Jalankan request `Login` untuk mendapatkan `Bearer token`.</li>
                    <li>4. Simpan token ke variable `token`, lalu lanjutkan pengujian endpoint role terkait.</li>
                    <li>5. Untuk tim mobile, gunakan `OpenAPI YAML/JSON` sebagai kontrak field dan error response.</li>
                </ol>

                <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                    Swagger UI di bawah memakai asset CDN. Jika browser di lingkungan kampus dibatasi internetnya, file download di atas tetap bisa dipakai penuh untuk integrasi.
                </div>
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Downloadable Example Payloads</h2>
                <p class="mt-2 text-sm text-slate-600">Contoh request dan response per role untuk mempercepat integrasi mobile tanpa menebak struktur body.</p>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <a href="{{ $mahasiswaPayloadUrl }}" class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-800 hover:bg-blue-100">
                        Payload Mahasiswa
                    </a>
                    <a href="{{ $dosenPayloadUrl }}" class="rounded-2xl border border-indigo-200 bg-indigo-50 px-4 py-3 text-sm font-medium text-indigo-800 hover:bg-indigo-100">
                        Payload Dosen
                    </a>
                    <a href="{{ $baakPayloadUrl }}" class="rounded-2xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800 hover:bg-teal-100">
                        Payload BAAK
                    </a>
                    <a href="{{ $superadminPayloadUrl }}" class="rounded-2xl border border-fuchsia-200 bg-fuchsia-50 px-4 py-3 text-sm font-medium text-fuchsia-800 hover:bg-fuchsia-100">
                        Payload Superadmin
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Preset Token Swagger</h2>
                <p class="mt-2 text-sm text-slate-600">Simpan bearer token sekali di browser ini, lalu Swagger UI akan memakainya lagi tanpa copy-paste berulang.</p>

                <label for="swagger-token" class="mt-5 block text-sm font-medium text-slate-700">Bearer Token</label>
                <textarea id="swagger-token" rows="4" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-emerald-500" placeholder="Tempel token API di sini..."></textarea>

                <div class="mt-4 flex flex-wrap gap-3">
                    <button id="save-swagger-token" type="button" class="rounded-2xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                        Simpan & Aktifkan Token
                    </button>
                    <button id="clear-swagger-token" type="button" class="rounded-2xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Hapus Token
                    </button>
                </div>

                <p id="swagger-token-status" class="mt-3 text-sm text-slate-500">Belum ada token tersimpan di browser ini.</p>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">SDK Helper & cURL Snippets</h2>
                    <p class="text-sm text-slate-600">Starter kit untuk developer yang ingin langsung menguji atau menyalin pola integrasi dasar ke aplikasi mobile.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-3 md:grid-cols-3">
                <a href="{{ $curlSnippetUrl }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 hover:bg-slate-100">
                    cURL Examples
                </a>
                <a href="{{ $flutterHelperUrl }}" class="rounded-2xl border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm font-medium text-cyan-800 hover:bg-cyan-100">
                    Flutter Helper
                </a>
                <a href="{{ $androidHelperUrl }}" class="rounded-2xl border border-lime-200 bg-lime-50 px-4 py-3 text-sm font-medium text-lime-800 hover:bg-lime-100">
                    Android Kotlin Helper
                </a>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-3 shadow-sm">
            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-3">
                <div id="swagger-ui" class="min-h-[720px]"></div>
            </div>
        </section>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script>
        window.addEventListener('load', function () {
            const storageKey = 'siakad.swagger.bearer_token';
            const tokenInput = document.getElementById('swagger-token');
            const tokenStatus = document.getElementById('swagger-token-status');
            const saveTokenButton = document.getElementById('save-swagger-token');
            const clearTokenButton = document.getElementById('clear-swagger-token');
            const existingToken = localStorage.getItem(storageKey) || '';

            tokenInput.value = existingToken;

            const updateStatus = (hasToken) => {
                tokenStatus.textContent = hasToken
                    ? 'Token tersimpan. Swagger UI akan memakai token ini untuk request yang membutuhkan auth.'
                    : 'Belum ada token tersimpan di browser ini.';
            };

            updateStatus(!!existingToken);

            if (!window.SwaggerUIBundle) {
                document.getElementById('swagger-ui').innerHTML =
                    '<div class="rounded-2xl border border-rose-200 bg-rose-50 p-6 text-sm text-rose-800">Swagger UI tidak berhasil dimuat. Anda tetap bisa menggunakan file OpenAPI dan Postman di bagian atas.</div>';
                return;
            }

            const ui = window.SwaggerUIBundle({
                url: @json($specYamlUrl),
                dom_id: '#swagger-ui',
                deepLinking: true,
                persistAuthorization: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                ],
                layout: 'BaseLayout',
            });

            const applyToken = (token) => {
                if (!token) {
                    return;
                }

                try {
                    ui.preauthorizeApiKey('bearerAuth', token);
                } catch (error) {
                    console.warn('Swagger preauthorize failed.', error);
                }
            };

            applyToken(existingToken);

            saveTokenButton.addEventListener('click', function () {
                const token = tokenInput.value.trim();
                localStorage.setItem(storageKey, token);
                updateStatus(!!token);
                applyToken(token);
            });

            clearTokenButton.addEventListener('click', function () {
                localStorage.removeItem(storageKey);
                tokenInput.value = '';
                updateStatus(false);
                window.location.reload();
            });
        });
    </script>
</x-app-layout>
