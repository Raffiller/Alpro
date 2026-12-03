<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Selection Sort</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            text-align: center;
            margin-top: 30px;
        }
        h3 {
            margin: 4px 0;
        }
        .form-box {
            margin-top: 40px;
        }
        input[type="number"] {
            width: 58px;
            padding: 3px;
            margin: 2px;
            text-align: left;
        }
        button {
            padding: 4px 10px;
            margin-left: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h3>MEMBUAT SORTING DENGAN METODE SELECTION SORT</h3>
    <h3>MAKUL ALPRO DENGAN PHP</h3>

    <div class="form-box">
        <p>MASUKAN ANGKA YANG AKAN DIURUTKAN</p>
        <form action="proses-selection-sort.php" method="POST">
            <?php for ($i = 0; $i < 10; $i++) : ?>
                <input type="number" name="data[]" min="0" max="999" step="1" required>
            <?php endfor; ?>
            <button type="submit">SORTING</button>
        </form>
    </div>

    <script>
        document.querySelectorAll('input[type="number"]').forEach((input) => {
            const min = Number(input.min);
            const max = Number(input.max);

            input.addEventListener('wheel', (e) => {
                e.preventDefault();
                const current = input.value === '' ? 0 : parseInt(input.value, 10);
                const step = e.deltaY < 0 ? 1 : -1;
                const next = Math.min(max, Math.max(min, (isNaN(current) ? 0 : current) + step));
                input.value = next;
            }, { passive: false });

            input.addEventListener('input', () => {
                if (input.value === '') return;
                const val = parseInt(input.value, 10);
                if (!isNaN(val)) {
                    if (val > max) input.value = max;
                    if (val < min) input.value = min;
                }
            });
        });
    </script>
</body>
</html>
