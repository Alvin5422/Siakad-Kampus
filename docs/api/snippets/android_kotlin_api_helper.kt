import okhttp3.MediaType.Companion.toMediaType
import okhttp3.OkHttpClient
import okhttp3.Request
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONObject

class SiakadApiHelper(
    private val baseUrl: String,
    private val client: OkHttpClient = OkHttpClient()
) {
    private var token: String? = null

    fun login(email: String, password: String, deviceName: String): JSONObject {
        val body = JSONObject()
            .put("email", email)
            .put("password", password)
            .put("device_name", deviceName)

        val request = Request.Builder()
            .url("$baseUrl/api/v1/auth/login")
            .post(body.toString().toRequestBody("application/json".toMediaType()))
            .addHeader("Accept", "application/json")
            .build()

        client.newCall(request).execute().use { response ->
            val payload = JSONObject(response.body!!.string())
            if (!response.isSuccessful || !payload.getBoolean("success")) {
                throw IllegalStateException(payload.optString("message", "Login gagal"))
            }

            token = payload.getJSONObject("data").getString("token")
            return payload
        }
    }

    fun getMahasiswaKhs(perPage: Int = 10): JSONObject {
        val request = Request.Builder()
            .url("$baseUrl/api/v1/mahasiswa/khs?per_page=$perPage")
            .get()
            .addHeader("Accept", "application/json")
            .addHeader("Authorization", "Bearer ${token.orEmpty()}")
            .build()

        client.newCall(request).execute().use { response ->
            val payload = JSONObject(response.body!!.string())
            if (!response.isSuccessful || !payload.getBoolean("success")) {
                throw IllegalStateException(payload.optString("message", "Gagal mengambil KHS"))
            }
            return payload
        }
    }

    fun submitAttendance(kelasKuliahId: Int, presensiPertemuanId: Int): JSONObject {
        val body = JSONObject()
            .put("kelas_kuliah_id", kelasKuliahId)
            .put("presensi_pertemuan_id", presensiPertemuanId)

        val request = Request.Builder()
            .url("$baseUrl/api/v1/mahasiswa/presensi")
            .post(body.toString().toRequestBody("application/json".toMediaType()))
            .addHeader("Accept", "application/json")
            .addHeader("Authorization", "Bearer ${token.orEmpty()}")
            .build()

        client.newCall(request).execute().use { response ->
            val payload = JSONObject(response.body!!.string())
            if (!response.isSuccessful || !payload.getBoolean("success")) {
                throw IllegalStateException(payload.optString("message", "Gagal submit presensi"))
            }
            return payload
        }
    }
}
