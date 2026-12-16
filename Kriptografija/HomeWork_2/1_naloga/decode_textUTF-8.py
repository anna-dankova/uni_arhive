file = open("decrypted_m.txt", "r", encoding="utf-8")
raw_text = file.read()
file.close()

clean_text = raw_text.replace("\n", "")
items = clean_text.split(",")

numbers = []
for item in items:
    stripped_item = item.strip()
    if stripped_item != "":
        number = int(stripped_item)
        numbers.append(number)

decoded_text = ""
for num in numbers:
    bit_len = num.bit_length()
    byte_len = (bit_len + 7) // 8
    byte_data = num.to_bytes(byte_len, "big")
    piece_of_text = byte_data.decode("utf-8", errors="replace")
    decoded_text = decoded_text + piece_of_text


print(decoded_text)
