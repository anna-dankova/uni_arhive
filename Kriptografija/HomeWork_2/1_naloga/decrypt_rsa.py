d = 173483978941569731132957808310756289
n = 181616909561370439873779243400436033
with open("rsa.txt", "r", encoding="utf-8") as f:
    parts = f.read().strip().split(",")

result = [str(pow(int(c), d, n)) for c in parts if c]

with open("decrypted_m.txt", "w", encoding="utf-8") as out:
    out.write(",".join(result))
