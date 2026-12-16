# Choose a small prime p to visualize all points on the curve
p = 97
E = EllipticCurve(GF(p), [-152, 722])

# Get all affine points on the curve (excluding the point at infinity O)
pts = [(int(P[0]), int(P[1])) for P in E.points() if not P.is_zero()]

print(f"For p = {p}, total number of points (including O): {E.cardinality()}")

# Plot the points along with the line of symmetry y = p/2
p_plot = scatter_plot(pts, facecolor='blue', edgecolor='blue', markersize=40, axes_labels=['x', 'y'])
sym_line = line([(0, p/2), (p, p/2)], color='red', linestyle='--', legend_label='Axis of symmetry y = p/2')

(p_plot + sym_line).show(xmin=0, xmax=p, ymin=0, ymax=p)
