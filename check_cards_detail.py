with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

print("--- Lines 1133 to 1165 ---")
for i in range(1132, 1165):
    print(f"{i+1}: {lines[i]}", end='')

print("\n--- Lines 1235 to 1275 ---")
for i in range(1234, min(1275, len(lines))):
    print(f"{i+1}: {lines[i]}", end='')
