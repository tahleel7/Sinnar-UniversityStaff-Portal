with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    text = f.read()

# Let's inspect lines around line 1130 to 1280
lines = text.splitlines()

# Print lines 1130 to 1275 with line numbers
for idx in range(1129, min(1275, len(lines))):
    print(f"{idx+1}: {lines[idx]}")
