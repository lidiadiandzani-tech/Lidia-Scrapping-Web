import json

with open('data_negara.json', 'r', encoding='utf-8') as f:
    data = json.load(f)

# Cetak Header Tabel
print(f"{'NEGARA':<30} | {'IBU KOTA':<20} | {'POPULASI':<15}")
print("-" * 70)

# Cetak 10 baris pertama saja agar tidak penuh
for item in data[:10]:
    print(f"{item['negara']:<30} | {item['ibu_kota']:<20} | {item['populasi']:<15}")