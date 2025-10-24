<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Motivasi Harian 🌸</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&display=swap');

        body {
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(135deg, #ffe6f2, #fff0f5);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .motivasi-box {
            width: 100%;
            max-width: 650px;
            background: #fff;
            border-radius: 25px;
            padding: 40px 50px;
            box-shadow: 0 10px 25px rgba(220, 53, 115, 0.25);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .motivasi-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(220, 53, 115, 0.35);
        }

        h2 {
            font-weight: 600;
            color: #d63384;
            margin-bottom: 25px;
        }

        p {
            font-size: 1.4rem;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn {
            background-color: #d63384;
            border: none;
            padding: 10px 25px;
            font-size: 1rem;
            border-radius: 10px;
        }

        .btn:hover {
            background-color: #b12e70;
        }
    </style>
</head>
<body>

    <div class="motivasi-box">
        <h2>Motivasi Harian 🌸</h2>
        <p>"<?= esc($quote) ?>"</p>
        <a href="<?= base_url('/dashboard'); ?>" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>

</body>
</html>
