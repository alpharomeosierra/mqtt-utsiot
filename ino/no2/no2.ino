#include <WiFi.h>
#include <PubSubClient.h>

const char* ssid = "Wokwi-GUEST";
const char* password = "";
const char* mqtt_server = "broker.hivemq.com";

const int RELAY_PIN = 2; 

WiFiClient espClient;
PubSubClient client(espClient);

unsigned long lastMsg = 0;

void callback(char* topic, byte* payload, unsigned int length) {
  Serial.print("Message arrived [");
  Serial.print(topic);
  Serial.print("] ");

  String message = "";
  for (int i = 0; i < length; i++) {
    message += (char)payload[i];
  }
  Serial.println(message);

  if (message == "ON") {
    Serial.println("Relay ON (Pin 2)");
    digitalWrite(RELAY_PIN, HIGH); 
  } 
  else if (message == "OFF") {
    Serial.println("Relay OFF (Pin 2)");
    digitalWrite(RELAY_PIN, LOW); 
  }
}

void reconnect() {
  while (!client.connected()) {
    Serial.print("Attempting MQTT connection...");
    String clientId = "ESP32Client-" + String(random(0xffff), HEX);
    if (client.connect(clientId.c_str())) {
      Serial.println("connected");
      client.subscribe("iots/relay"); 
    } else {
      Serial.print("failed, rc=");
      Serial.print(client.state());
      Serial.println(" -> see meaning below");
      delay(5000);
    }
  }
}


void setup() {
  Serial.begin(115200);

  pinMode(RELAY_PIN, OUTPUT);
  digitalWrite(RELAY_PIN, LOW); 
  
  WiFi.begin(ssid, password);
  Serial.print("Connecting to WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\nConnected to WiFi!");
  
  client.setServer(mqtt_server, 1883);
  client.setCallback(callback);
}

void loop() {
  if (!client.connected()) {
    reconnect();
  }
  client.loop(); 

  unsigned long now = millis();
  
  if (now - lastMsg > 5000) {
    lastMsg = now;

    float suhu = random(20, 35);
    float humidity = random(40, 70);
    float lux = random(10, 200);

    String payload = "{\"suhu\":" + String(suhu) + ",\"humidity\":" + String(humidity) + ",\"lux\":" + String(lux) + "}";
    Serial.print("Publishing: ");
    Serial.println(payload);
    client.publish("iots/data", payload.c_str()); 
  }
}