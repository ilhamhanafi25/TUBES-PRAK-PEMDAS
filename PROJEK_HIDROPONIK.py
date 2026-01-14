import threading
import requests
from gpiozero import DistanceSensor, LED, Buzzer, OutputDevice
from time import sleep
import time

# Inisialisasi sensor jarak, LED, dan buzzer
sensor = DistanceSensor(echo=24, trigger=23)
led = LED(27)
buzzer = Buzzer(22)
pompa= OutputDevice(17)
ketinggian = 20

# Fungsi untuk mengirim data ke URL setiap 1 menit
def kirim_data():
    while True:
        jarak = sensor.distance * 100
        # Mengirimkan data menggunakan metode
        if jarak <= ketinggian:
            try:
                requests.get(f'http://192.168.43.165/api_pemdas/controller/add.php?jarak={jarak:.2f}')
            except Exception as e:
                print(f"Terjadi kesalahan: {e}")
        else:
            print('Jarak Lebih dari 20')
        
        sleep(10)  # Tunggu 1 menit sebelum mengirim data lagi

# Menjalankan thread untuk pengiriman data setiap 1 menit
threading.Thread(target=kirim_data, daemon=True).start()

# Loop utama untuk sensor jarak, LED, dan buzzer
while True:
    jarak = sensor.distance * 100
    
    if jarak <= ketinggian:
        if jarak <= 4:
            led.off()
            pompa.off()
            buzzer.off()
            print(f"Jarak: {jarak:.2f}")
        elif jarak > 4 and jarak < 8:
            led.on()
            pompa.on()
            buzzer.on()
            print(f"Jarak: {jarak:.2f}")
        else:
            pompa.on()
            print(f"Jarak: {jarak:.2f}")
    else :
        print('Jarak lebih dari 20')
        led.off()
        pompa.off()
        buzzer.off()