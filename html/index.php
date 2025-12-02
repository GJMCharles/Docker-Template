<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP + Nginx + MariaDB Docker App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            padding: 40px 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        h1 {
            color: #4a5568;
            margin-bottom: 10px;
            font-size: 2.5rem;
        }
        
        .subtitle {
            color: #718096;
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        
        .status-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card h2 {
            color: #4a5568;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card h2 i {
            color: #667eea;
        }
        
        .card-content {
            color: #718096;
        }
        
        .links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .link-button {
            display: block;
            background: white;
            color: #4a5568;
            padding: 20px;
            text-align: center;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .link-button:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
            border-color: #5a67d8;
        }
        
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .status-success {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .status-info {
            background: #bee3f8;
            color: #2a4365;
        }
        
        .php-info {
            margin-top: 15px;
            padding: 15px;
            background: #f7fafc;
            border-radius: 10px;
            font-family: 'Courier New', monospace;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            h1 {
                font-size: 2rem;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-server"></i> Docker PHP Stack</h1>
            <p class="subtitle">PHP + Nginx + MariaDB Development Environment</p>
            
            <div class="status-cards">
                <div class="card">
                    <h2><i class="fab fa-php"></i> PHP Status</h2>
                    <div class="card-content">
                        <p>Version: <strong><?php echo phpversion(); ?></strong></p>
                        <p>Server API: <strong><?php echo php_sapi_name(); ?></strong></p>
                        <span class="status status-success">RUNNING</span>
                    </div>
                </div>
                
                <div class="card">
                    <h2><i class="fas fa-database"></i> Database Status</h2>
                    <div class="card-content">
                        <p>MariaDB Server: <strong>Ready</strong></p>
                        <p>Default Database: <strong>app_db</strong></p>
                        <p>Connection Test: 
                            <?php
                            try {
                                $conn = new mysqli('mariadb', 'app_user', 'userpassword', 'app_db');
                                if ($conn->connect_error) {
                                    throw new Exception("Connection failed");
                                }
                                echo '<span class="status status-success">CONNECTED</span>';
                                $conn->close();
                            } catch (Exception $e) {
                                echo '<span class="status" style="background:#fed7d7;color:#9b2c2c;">DISCONNECTED</span>';
                            }
                            ?>
                        </p>
                    </div>
                </div>
                
                <div class="card">
                    <h2><i class="fas fa-network-wired"></i> Services</h2>
                    <div class="card-content">
                        <p>Nginx Web Server: <strong>Running</strong></p>
                        <p>phpMyAdmin: <strong>Available</strong></p>
                        <p>PHP-FPM: <strong>Active</strong></p>
                        <span class="status status-info">ALL SYSTEMS GO</span>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="links">
            <a href="/" class="link-button">
                <i class="fas fa-home"></i> Home Page
            </a>
            <a href="/info.php" class="link-button">
                <i class="fas fa-info-circle"></i> PHP Info
            </a>
            <a href="/db-test.php" class="link-button">
                <i class="fas fa-database"></i> Database Test
            </a>
            <a href="http://localhost:8081" target="_blank" class="link-button">
                <i class="fas fa-table"></i> phpMyAdmin
            </a>
        </div>
    </div>
    
    <footer>
        <p>Docker PHP Stack | Created with ❤️ | Ports: Nginx (8080), MariaDB (3306), phpMyAdmin (8081)</p>
    </footer>
</body>
</html>
