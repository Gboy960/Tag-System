#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiClientSecure.h>
#include <SPI.h>
#include <MFRC522.h>
#include <U8g2lib.h>

// OLED Setup
U8G2_SH1106_128X64_NONAME_F_HW_I2C u8g2(U8G2_R0, /* reset=*/ U8X8_PIN_NONE, 7, 6);

// RFID Setup
#define RST_PIN         11  // RST
#define SS_PIN          15  // SDA/SS
#define ROTARY_BUTTON_PIN 1 // Rotary push button
MFRC522 mfrc522(SS_PIN, RST_PIN);

// WiFi credentials
const char* ssid = "Cudy-DCD0";
const char* password = "65187623";

// Replace with your actual local IP for XAMPP
const char* serverName = "http://192.168.10.128/GoshawRFID/attendance.php";

// Location device name
const char* deviceName = "Blesberg";

// Display variables
String oled_line1 = "Goshaw RFID System";
String oled_line2 = "Ready";
String oled_line3 = "Scan your tag";
String oled_line4 = "";
int wifiBars = 0;

unsigned long displayUntil = 0;

// WiFi signal icon (8x8)
static const unsigned char PROGMEM wifi_icon[] = {
  0x00, 0x00, 0x18, 0x24,
  0x42, 0x81, 0x42, 0x24
};

void setup() {
  Serial.begin(115200);
  SPI.begin(18, 12, 13); // SCK, MISO, MOSI
  pinMode(ROTARY_BUTTON_PIN, INPUT_PULLUP);
  mfrc522.PCD_Init();
  u8g2.begin();

  WiFi.begin(ssid, password);
  Serial.print("Connecting to WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\nConnected to WiFi");

  updateWiFiSignal();

  oled_line1 = String(deviceName) + " System";
  oled_line2 = "WiFi Connected";
  oled_line3 = "Scan your tag";
  oled_line4 = "";
  updateDisplay();
}

void loop() {
  static unsigned long lastSignalCheck = 0;
  if (millis() - lastSignalCheck > 10000) {
    updateWiFiSignal();
    lastSignalCheck = millis();
    updateDisplay();
  }

  if (mfrc522.PICC_IsNewCardPresent() && mfrc522.PICC_ReadCardSerial()) {
    String uidStr = "";
    for (byte i = 0; i < mfrc522.uid.size; i++) {
      if (mfrc522.uid.uidByte[i] < 0x10) uidStr += "0";
      uidStr += String(mfrc522.uid.uidByte[i], HEX);
    }
    uidStr.toUpperCase();
    mfrc522.PICC_HaltA();

    if (WiFi.status() == WL_CONNECTED) {
      WiFiClientSecure client;
      client.setInsecure();
      HTTPClient http;

      http.begin(client, serverName);
      http.addHeader("Content-Type", "application/x-www-form-urlencoded");
      String postData = "uid=" + uidStr + "&location=" + String(deviceName);

      int httpResponseCode = http.POST(postData);
      String response = http.getString();
      response.trim();

      Serial.println("Post Data: " + postData);
      Serial.println("Raw Response: [" + response + "]");

      if (httpResponseCode == 200) {
        int p1 = response.indexOf('|');
        int p2 = response.indexOf('|', p1 + 1);
        int p3 = response.indexOf('|', p2 + 1);
        int p4 = response.indexOf('|', p3 + 1);

        if (p1 >= 0 && p2 > p1 && p3 > p2 && p4 > p3) {
          String name = response.substring(0, p1);
          String status = response.substring(p1 + 1, p2);
          String timestamp = response.substring(p2 + 1, p3);
          String surname = response.substring(p3 + 1, p4);
          String location = response.substring(p4 + 1);

          oled_line1 = String(deviceName) + " System";
          oled_line2 = name + " " + surname;
          oled_line3 = "Status: " + status;
          oled_line4 = timestamp;

          Serial.println("Parsed: " + name + " " + surname + ", " + status + ", " + timestamp + ", " + location);
        } else {
          oled_line1 = String(deviceName) + " System";
          oled_line2 = "Parse Error";
          oled_line3 = response;
          oled_line4 = "";
        }
      } else {
        oled_line1 = String(deviceName) + " System";
        oled_line2 = "HTTP Error";
        oled_line3 = "Code: " + String(httpResponseCode);
        oled_line4 = "";
      }

      http.end();
    } else {
      oled_line1 = String(deviceName) + " System";
      oled_line2 = "WiFi Error";
      oled_line3 = "Disconnected";
      oled_line4 = "";
    }

    updateDisplay();

    unsigned long startTime = millis();
    while (millis() - startTime < 5000) {
      if (digitalRead(ROTARY_BUTTON_PIN) == LOW) break;
      delay(10);
    }
  }

  if (millis() > displayUntil && displayUntil != 0) {
    oled_line1 = String(deviceName) + " System";
    oled_line2 = "Ready";
    oled_line3 = "Scan your tag";
    oled_line4 = "";
    updateDisplay();
    displayUntil = 0;
  }
}

void updateWiFiSignal() {
  if (WiFi.status() == WL_CONNECTED) {
    long rssi = WiFi.RSSI();
    wifiBars = (rssi > -50) ? 4 : (rssi > -60) ? 3 : (rssi > -70) ? 2 : (rssi > -80) ? 1 : 0;
  } else {
    wifiBars = 0;
  }
}

void updateDisplay() {
  u8g2.clearBuffer();
  u8g2.setFont(u8g2_font_6x12_tf);
  u8g2.drawStr(0, 15, oled_line1.c_str());
  u8g2.drawStr(0, 30, oled_line2.c_str());
  u8g2.drawStr(0, 45, oled_line3.c_str());
  u8g2.drawStr(0, 60, oled_line4.c_str());

  const int iconX = 128 - 8;
  const int iconY = 0;
  u8g2.drawXBMP(iconX, iconY, 8, 8, wifi_icon);
  if (wifiBars >= 1) u8g2.drawDisc(iconX + 4, iconY + 7, 0);
  if (wifiBars >= 2) u8g2.drawLine(iconX + 3, iconY + 5, iconX + 5, iconY + 5);
  if (wifiBars >= 3) u8g2.drawLine(iconX + 2, iconY + 3, iconX + 6, iconY + 3);
  if (wifiBars == 4) u8g2.drawLine(iconX + 1, iconY + 1, iconX + 7, iconY + 1);

  u8g2.sendBuffer();
}
