#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiManager.h> 

// ================= PENGATURAN IP LAPTOP =================
// IP Laptop Anda (Sesuai kodingan terakhir Anda)
String serverName = "http://192.168.108.61/uasiot/esp-api.php"; 

// ================= HARDWARE =================
#define PIN_SOIL       35   
#define PIN_PH_DATA    34   
// #define PIN_PH_CTRL 13  <-- Hapus/Komentari ini (karena VCC sudah pindah ke 3.3V)
#define PIN_RELAY      26   

const bool RELAY_ACTIVE_LOW = true; 
const int SOIL_DRY_ADC = 4095; 
const int SOIL_WET_ADC = 1400; 
const int TARGET_PERSEN = 50; 

// ================= FUNGSI BANTUAN =================
void relayWrite(bool state) {
  if (RELAY_ACTIVE_LOW) digitalWrite(PIN_RELAY, state ? LOW : HIGH);
  else digitalWrite(PIN_RELAY, state ? HIGH : LOW);
}

int readAvgADC(int pin, int n = 20) { // Saya naikkan sampel jadi 20 biar lebih stabil
  long sum = 0;
  for (int i = 0; i < n; i++) { 
    sum += analogRead(pin); 
    delay(5); 
  }
  return (int)(sum / n);
}

// ================= SETUP =================
void setup() {
  Serial.begin(115200);
  
  // pinMode(PIN_PH_CTRL, OUTPUT); <-- Tidak perlu lagi
  pinMode(PIN_RELAY, OUTPUT);
  pinMode(PIN_PH_DATA, INPUT);
  pinMode(PIN_SOIL, INPUT);
  
  // digitalWrite(PIN_PH_CTRL, LOW); <-- Tidak perlu
  relayWrite(false);

  // ================= BAGIAN WIFI MANAGER =================
  WiFiManager wm;
  // wm.setDebugOutput(true); // Matikan debug biar serial monitor bersih

  // --- PERBAIKAN: MATIKAN RESET SETTINGS ---
  // Beri tanda // di depannya agar WiFi tersimpan permanen
  // wm.resetSettings(); 
  // -----------------------------------------

  wm.setConfigPortalTimeout(180);

  Serial.println("Sedang mencoba konek WiFi...");
  
  bool res = wm.autoConnect("SmartGarden-Setup", "password123"); 

  if(!res) {
      Serial.println("Gagal konek atau timeout");
  } 
  else {
      Serial.println("\nBERHASIL KONEK WIFI!");
      Serial.print("IP ESP32: ");
      Serial.println(WiFi.localIP());
  }
}

void loop() {
  // Pastikan WiFi Konek
  if(WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    
    // 1. Baca Sensor Soil
    int soilAdc = readAvgADC(PIN_SOIL, 10);
    int persen = map(soilAdc, SOIL_DRY_ADC, SOIL_WET_ADC, 0, 100);
    if(persen < 0) persen = 0; if(persen > 100) persen = 100;

    // 2. Baca Sensor pH (LANGSUNG, TANPA DELAY ON/OFF)
    // Asumsi: Kabel VCC Sensor sudah dicolok ke 3V3 ESP32 (Nyala Terus)
    int phAdc = readAvgADC(PIN_PH_DATA, 20); 
    
    float v = (phAdc * 3.3) / 4095.0;
    
    // Rumus Dasar
    float ph_mentah = 7.0 + (2.50 - v) / 0.18;

    // --- BAGIAN KALIBRASI/OFFSET ---
    // Karena tadi terbaca 12 padahal harusnya 7 (Selisih 5)
    // Kita kurangi hasilnya dengan 5.0
    float ph = ph_mentah - 5.0; 
    // -------------------------------

    // Batasi pH 0-14
    if(ph < 0) ph = 0; 
    if(ph > 14) ph = 14; 
    
    // --- DEBUGGING (PENTING BUAT CEK HASIL) ---
    Serial.println("\n-----------------------------");
    Serial.print("Soil: "); Serial.print(persen); Serial.println("%");
    Serial.print("PH Mentah (ADC): "); Serial.print(phAdc);
    Serial.print(" | Volt: "); Serial.print(v);
    Serial.print(" | PH Final: "); Serial.println(ph);
    Serial.println("-----------------------------");

    // 3. Kirim Data
    String serverPath = serverName + "?soil=" + String(persen) + "&ph=" + String(ph);
    // Serial.print("Kirim: "); Serial.println(serverPath);
    
    http.begin(serverPath.c_str());
    int httpResponseCode = http.GET();
    
    if (httpResponseCode > 0) {
      String payload = http.getString();
      Serial.println("Jawab Server: " + payload);
      
      bool pumpOn = false;
      if (payload == "AUTO") {
        pumpOn = (persen < TARGET_PERSEN);
      } else if (payload == "MANUAL_ON") {
        pumpOn = true;
      } else {
        pumpOn = false;
      }
      relayWrite(pumpOn);
    }
    http.end();
  } 
  else {
    Serial.println("WiFi Putus...");
  }
  delay(1000); 
}