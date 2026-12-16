d = 173483978941569731132957808310756289
n = 181616909561370439873779243400436033

f = open("rsa.txt", "r", encoding="utf-8")
parts = f.read().replace("\n", "").split(",")
f.close()

result = [str(pow(int(c), d, n)) for c in parts if c]

with open("decrypted_m.txt", "w", encoding="utf-8") as out:
    out.write(",".join(result))

