import 'dart:convert';

import 'package:http/http.dart' as http;

class SiakadApiClient {
  SiakadApiClient({
    required this.baseUrl,
    http.Client? httpClient,
  }) : _http = httpClient ?? http.Client();

  final String baseUrl;
  final http.Client _http;
  String? _token;

  Map<String, String> get _headers => {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        if (_token != null) 'Authorization': 'Bearer $_token',
      };

  Future<void> login({
    required String email,
    required String password,
    required String deviceName,
  }) async {
    final response = await _http.post(
      Uri.parse('$baseUrl/api/v1/auth/login'),
      headers: _headers,
      body: jsonEncode({
        'email': email,
        'password': password,
        'device_name': deviceName,
      }),
    );

    final payload = jsonDecode(response.body) as Map<String, dynamic>;
    if (response.statusCode != 200 || payload['success'] != true) {
      throw Exception(payload['message'] ?? 'Login gagal');
    }

    _token = payload['data']['token'] as String;
  }

  Future<Map<String, dynamic>> fetchMahasiswaKhs({int perPage = 10}) async {
    final response = await _http.get(
      Uri.parse('$baseUrl/api/v1/mahasiswa/khs?per_page=$perPage'),
      headers: _headers,
    );

    return _decode(response);
  }

  Future<Map<String, dynamic>> submitMahasiswaAttendance({
    required int kelasKuliahId,
    required int presensiPertemuanId,
  }) async {
    final response = await _http.post(
      Uri.parse('$baseUrl/api/v1/mahasiswa/presensi'),
      headers: _headers,
      body: jsonEncode({
        'kelas_kuliah_id': kelasKuliahId,
        'presensi_pertemuan_id': presensiPertemuanId,
      }),
    );

    return _decode(response);
  }

  Future<Map<String, dynamic>> gradeTaskSubmission({
    required int tugasId,
    required int pengumpulanId,
    required double nilai,
    String? feedback,
  }) async {
    final response = await _http.post(
      Uri.parse('$baseUrl/api/v1/dosen/tugas/$tugasId/pengumpulan/$pengumpulanId/nilai'),
      headers: _headers,
      body: jsonEncode({
        'nilai': nilai,
        'feedback': feedback,
      }),
    );

    return _decode(response);
  }

  Map<String, dynamic> _decode(http.Response response) {
    final payload = jsonDecode(response.body) as Map<String, dynamic>;

    if (response.statusCode >= 400 || payload['success'] != true) {
      throw Exception(payload['message'] ?? 'Request API gagal');
    }

    return payload;
  }
}
