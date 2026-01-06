<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Sistem Informasi Akademik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>

    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #16a085;
        }
        
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .landing-container {
            text-align: center;
            color: white;
            padding: 2rem;
        }
        
        .landing-title {
            font-size: clamp(2.5rem, 8vw, 5rem);
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }
        
        .landing-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
        }
        
        .btn-start {
            background: white;
            color: #764ba2;
            padding: 1rem 3rem;
            font-size: 1.2rem;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .btn-start:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            background: #f8f9fa;
        }
        
        .features {
            margin-top: 3rem;
            display: flex;
            gap: 2rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .feature-box {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 15px;
            width: 200px;
        }
        
        .feature-box h5 {
            margin-top: 0.5rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <h1 class="landing-title">SIAKAD</h1>
        <p class="landing-subtitle">Sistem Informasi Akademik Terpadu</p>
        
        <a href="/login" class="btn btn-start">Mulai Sekarang</a>
        
        <div class="features">
            <div class="feature-box">
                <h5>📚 Kelola Mata Kuliah</h5>
                <p>Sistem manajemen mata kuliah yang mudah</p>
            </div>
            <div class="feature-box">
                <h5>👥 Data Mahasiswa</h5>
                <p>Kelola data mahasiswa dengan efisien</p>
            </div>
            <div class="feature-box">
                <h5>📊 Dashboard</h5>
                <p>Pantau aktivitas akademik dengan mudah</p>
            </div>
        </div>
    </div>
</body>
</html>