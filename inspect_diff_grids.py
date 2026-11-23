with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

for line_idx in [316, 344, 364, 377, 660]:
    print(f"--- Line {line_idx+1} ---")
    for j in range(max(0, line_idx-2), min(len(lines), line_idx+4)):
        print(f"{j+1}: {lines[j]}", end='')
