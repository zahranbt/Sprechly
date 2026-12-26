# Google Gemini API Setup Instructions

## Cara Mengatur Google Gemini API Key untuk SprechlyID

### 1. Buat Google Gemini API Key

1. Kunjungi [Google AI Studio](https://aistudio.google.com/app/apikey)
2. Login dengan akun Google Anda
3. Klik tombol "Create API key"
4. Pilih project atau buat project baru, lalu salin API key yang dibuat
5. **PENTING**: Simpan API key Anda dengan aman dan jangan bagikan ke publik

### 2. Konfigurasi Environment Variables

Di file `.env` di root project, tambahkan atau update baris berikut:

```env
GEMINI_API_KEY=AIzaSy...
GEMINI_ENDPOINT=[https://generativelanguage.googleapis.com/v1beta](https://generativelanguage.googleapis.com/v1beta)
GEMINI_MODEL=gemini-3.5-flash-lite
GEMINI_TIMEOUT=14
GEMINI_MAX_RETRIES=3