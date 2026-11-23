with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

for i in range(540, 575):
    print(f"{i+1}: {lines[i]}", end='')
