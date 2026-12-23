Izjava o samostojni izdelavi

Podpisana Anna Dankova, vpisna številka 35250060, izjavljam, da sem vse datoteke s kodo (17 datotek) v tej mapi izdelala samostojno, brez nedovoljene pomoči drugih oseb in z uporabo samo dovoljenih virov. Orodja umetne inteligence, ki sem jih uporabila, in njihovi pozivi (prompti) so navedeni v PDF dokumentu.

Datum: 30.12.2026
Podpis: Anna Dankova







# 2. Domača naloga – Uvod v kriptografijo 2026/2027

Avtorica: Anna Dankova, vpisna številka 35250060
Datum: 30.12.2026

Skupaj je v mapi 17 datotek s kodo: 4 za 1. nalogo in 13 za 2. nalogo.

## Navodila za zagon

- Programski jezik: Python 3.15.3 (datoteke .py)
- SageMath: [VPIŠI VERZIJO] (datoteke .sage), zagnano na računalniku ali v spletnem okolju SageMathCell (https://sagecell.sagemath.org)
- Datoteke zaženem po vrsti, kot je napisano spodaj.

---

## 1. DEL – Naloga 1 (RSA), 4 datoteke

Podatki: n = 181616909561370439873779243400436033, e = 7664573023235005409
Faktorizacija n je narejena na spletni strani https://factordb.com (p in q).

1. Key_d.py – izračuna φ(n) in zasebni ključ d s funkcijo pow(e, -1, phi).
2. decrypt_rsa.py – prebere bloke iz rsa.txt, za vsak blok izračuna m = c^d mod n in shrani rezultate v decrypted_m.txt.
3. decode_textUTF-8.py – prvi poskus: števila iz decrypted_m.txt pretvori v bajte (UTF-8, osnova 256). Rezultat ni berljiv.
4. decode_text.py – končni dekoder: števila iz decrypted_m.txt pretvori v črke s slovensko abecedo (osnova 25, dolžina bloka 6). Izpiše berljivo slovensko besedilo.

---

## 2. DEL – Naloga 2 (eliptična krivulja in podpis ECDSA), 13 datotek

Krivulja: y^2 = x^3 - 152x + 722 (mod p), p = 535535859111018142531899743984398807

1. plot_elliptic_curve.sage – risanje krivulje za majhen p = 97 (samo za lažje razumevanje).
2. count_elliptic_points.sage – število točk na krivulji (E.cardinality()).
3. pont_a.py – izračun y za x = 0, dobimo bazično točko A.
4. ec_scalar_mul.sage – javni ključ B = m * A.
5. ecdsa_signature.sage – izvleček h (SHA3-224) skrajšamo na z (najbolj levih bitlen(n) bitov).
6. ec_point_mult.sage – točka R = k * A.
7. sig_part_r.sage – r = xR mod n.
8. sig_part_s.py – s = k^(-1) * (z + r * m) mod n.
9. step1_check_range.py – preverjanje, ali sta r in s med 1 in n.
10. step2_inverse_w.py – w = s^(-1) mod n.
11. step3_scalars_u1_u2.py – u1 in u2.
12. step4_point_addition_V.sage – točki P1 = u1 * A, P2 = u2 * B in V = P1 + P2.
13. step5_verify_signature.py – primerjava xV z r. Izpiše: Podpis je veljaven: True.

---

## Uporabljena orodja

FactorDB, dCode.fr (RSA), SageMathCell, orodja umetne inteligence (GPT-6.2 in drugo). Vsi LLM-pozivi (prompti) so zapisani v PDF dokumentu.
Ta README je bil sgeneriran s pomočjo umetne inteligence Sonnet 5.5