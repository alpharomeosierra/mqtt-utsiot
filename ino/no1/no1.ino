#include <Arduino.h>
#include "DHT.h"

#define DHTPIN 13        // DHT22 data pin
#define DHTTYPE DHT22   // DHT sensor type

#define GREEN_LED 5
#define YELLOW_LED 10
#define RED_LED 12
#define RELAY_PIN 17
#define BUZZER 14

DHT dht(DHTPIN, DHTTYPE);

void setup() {
  Serial.begin(115200);
  dht.begin();

  pinMode(GREEN_LED, OUTPUT);
  pinMode(YELLOW_LED, OUTPUT);
  pinMode(RED_LED, OUTPUT);
  pinMode(RELAY_PIN, OUTPUT);
  pinMode(BUZZER, OUTPUT);

  // Initialize all outputs to LOW
  digitalWrite(GREEN_LED, LOW);
  digitalWrite(YELLOW_LED, LOW);
  digitalWrite(RED_LED, LOW);
  digitalWrite(RELAY_PIN, LOW);
  digitalWrite(BUZZER, LOW);

}

void loop() {
  float temp = dht.readTemperature(); // Celsius
  float hum = dht.readHumidity();

  if (isnan(temp) || isnan(hum)) {
    Serial.println("Failed to read from DHT sensor!");
    delay(2000);
    return;
  }

  Serial.print("Temperature: ");
  Serial.print(temp);
  Serial.print("°C, Humidity: ");
  Serial.print(hum);
  Serial.println("%");

  // --- Temperature Conditions ---
  if (temp > 35) {
  // Overheat alert
  digitalWrite(RED_LED, HIGH);
  digitalWrite(YELLOW_LED, LOW);
  digitalWrite(GREEN_LED, LOW);
  tone(BUZZER, 1000); // play 1kHz tone
  digitalWrite(RELAY_PIN, HIGH);
}
else if (temp >= 30 && temp <= 35) {
  // Medium temperature
  digitalWrite(YELLOW_LED, HIGH);
  digitalWrite(GREEN_LED, LOW);
  digitalWrite(RED_LED, LOW);
  noTone(BUZZER); // stop buzzer
  digitalWrite(RELAY_PIN, LOW);
}
else {
  // Normal temperature
  digitalWrite(GREEN_LED, HIGH);
  digitalWrite(YELLOW_LED, LOW);
  digitalWrite(RED_LED, LOW);
  noTone(BUZZER); // stop buzzer
  digitalWrite(RELAY_PIN, LOW);
}

  delay(2000); // 2-second update rate
}
