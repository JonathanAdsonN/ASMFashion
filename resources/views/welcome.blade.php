<?php
$pesan = "EVAN GAY";
$sub_pesan = "Semoga sukses cari cewek";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pesan; ?></title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #ffffff;
            text-align: center;
        }
        h1 {
            font-size: 4rem;
            letter-spacing: 6px;
            margin: 0;
            text-transform: uppercase;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1.5s ease-in-out;
        }
        p {
            font-size: 1.2rem;
            margin-top: 15px;
            opacity: 0.85;
            font-weight: 300;
            animation: fadeIn 2.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <h1><?php echo $pesan; ?></h1>
    <p><?php echo $sub_pesan; ?></p>

</body>
</html>