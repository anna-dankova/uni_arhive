alphabet = "ABCČDEFGHIJKLMNOPRSŠTUVZŽ"

def decode(m):
    res = ""
    for i in range(6):
        remainder = m % 25
        res = alphabet[remainder] + res
        m = m // 25
    return res

f = open("decrypted_m.txt", "r", encoding="utf-8")
data = f.read().replace("\n", "").split(",")
f.close()

text = ""
for x in data:
    if x.strip() != "":
        num = int(x)
        text = text + decode(num)

print(text)
with open("result.txt", "w", encoding="utf-8") as out:
    out.write(text)

