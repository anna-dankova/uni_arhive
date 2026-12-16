p = 535535859111018142531899743984398807
E = EllipticCurve(GF(p), [-152, 722])

# Count the total number of points (including the point at infinity O)
N = E.cardinality()
print("Total number of points (including O):", N)
print("Number of affine points (x, y):", N - 1)
