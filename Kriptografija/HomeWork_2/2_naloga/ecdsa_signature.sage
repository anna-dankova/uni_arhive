# Message digest h = SHA3-224(x)
h = 4893732374433071214910005958139022288119997338263087572330539218513
n = 535535859111018143316674607829810201

# Keep the 119 leftmost bits by discarding the 105 rightmost bits
z = h >> (224 - n.nbits())

print("Bit length of n : ", n.nbits())
print("z = ", z)