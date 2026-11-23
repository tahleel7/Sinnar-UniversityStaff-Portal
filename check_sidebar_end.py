with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

for i in range(1290, 1330):
    if i < len(lines):
        print(f"{i+1}: {lines[i]}", end='')
