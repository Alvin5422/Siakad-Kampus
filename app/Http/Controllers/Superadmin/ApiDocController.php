<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ApiDocController extends Controller
{
    public function index(): View
    {
        return view('superadmin.api-docs.index', [
            'specYamlUrl' => route('superadmin.api-docs.spec', ['format' => 'yaml']),
            'specJsonUrl' => route('superadmin.api-docs.spec', ['format' => 'json']),
            'collectionUrl' => route('superadmin.api-docs.asset', ['asset' => 'collection']),
            'localEnvironmentUrl' => route('superadmin.api-docs.asset', ['asset' => 'env-local']),
            'stagingEnvironmentUrl' => route('superadmin.api-docs.asset', ['asset' => 'env-staging']),
            'productionEnvironmentUrl' => route('superadmin.api-docs.asset', ['asset' => 'env-production']),
            'mahasiswaPayloadUrl' => route('superadmin.api-docs.asset', ['asset' => 'payload-mahasiswa']),
            'dosenPayloadUrl' => route('superadmin.api-docs.asset', ['asset' => 'payload-dosen']),
            'baakPayloadUrl' => route('superadmin.api-docs.asset', ['asset' => 'payload-baak']),
            'superadminPayloadUrl' => route('superadmin.api-docs.asset', ['asset' => 'payload-superadmin']),
            'curlSnippetUrl' => route('superadmin.api-docs.asset', ['asset' => 'snippet-curl']),
            'flutterHelperUrl' => route('superadmin.api-docs.asset', ['asset' => 'snippet-flutter']),
            'androidHelperUrl' => route('superadmin.api-docs.asset', ['asset' => 'snippet-android']),
        ]);
    }

    public function spec(string $format): Response
    {
        abort_unless(in_array($format, ['yaml', 'json'], true), 404);

        $path = base_path('docs/api/siakad-v1-openapi.' . $format);
        abort_unless(File::exists($path), 404);

        $contentType = $format === 'json'
            ? 'application/json'
            : 'application/yaml';

        return response(File::get($path), 200, [
            'Content-Type' => $contentType,
        ]);
    }

    public function asset(string $asset): BinaryFileResponse
    {
        $map = [
            'collection' => 'SIAKAD-STIKS-API-v1.postman_collection.json',
            'env-local' => 'SIAKAD-STIKS-local.postman_environment.json',
            'env-staging' => 'SIAKAD-STIKS-staging.postman_environment.json',
            'env-production' => 'SIAKAD-STIKS-production.postman_environment.json',
            'payload-mahasiswa' => 'examples/mahasiswa.payload-examples.json',
            'payload-dosen' => 'examples/dosen.payload-examples.json',
            'payload-baak' => 'examples/baak.payload-examples.json',
            'payload-superadmin' => 'examples/superadmin.payload-examples.json',
            'snippet-curl' => 'snippets/siakad-api-examples.sh',
            'snippet-flutter' => 'snippets/flutter_api_client_example.dart',
            'snippet-android' => 'snippets/android_kotlin_api_helper.kt',
        ];

        abort_unless(array_key_exists($asset, $map), 404);

        $path = base_path('docs/api/' . $map[$asset]);
        abort_unless(File::exists($path), 404);

        return response()->download($path);
    }
}
