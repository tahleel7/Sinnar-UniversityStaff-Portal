with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

print("Lines 200-220:")
for i in range(199, min(220, len(lines))):
    print(f"{i+1}: {lines[i]}", end='')

print("\n" + "="*50 + "\n")

print("Lines 1140-1180:")
for i in range(1139, min(1185, len(lines))):
    print(f"{i+1}: {lines[i]}", end='')

print("\n" + "="*50 + "\n")

print("Lines 1350-1380:")
for i in range(1349, min(1385, len(lines))):
    print(f"{i+1}: {lines[i]}", end='')
